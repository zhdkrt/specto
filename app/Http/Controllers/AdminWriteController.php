<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Person;
use App\Models\Review;
use App\Models\Season;
use App\Models\Title;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminWriteController
{
    private array $uploads = [];

    private function mediaRules(): array
    {
        return ['video' => ['nullable', 'file', 'mimes:mp4,webm', 'max:4194304'], 'duration_seconds' => ['nullable', 'integer', 'min:1', 'max:604800']];
    }

    private function imageRules(): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
    }

    private function upload(Request $request, string $field, string $directory, string $disk): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }
        $path = $request->file($field)->store($directory, $disk);
        if (! $path) {
            throw ValidationException::withMessages([$field => 'Не удалось сохранить файл.']);
        }
        $this->uploads[] = [$disk, $path];

        return $path;
    }

    private function transaction(callable $callback)
    {
        try {
            return DB::transaction($callback);
        } catch (\Throwable $e) {
            foreach ($this->uploads as [$disk, $path]) {
                Storage::disk($disk)->delete($path);
            }
            throw $e;
        }
    }

    private function video(Request $request, ?Video $existing): ?Video
    {
        if ($request->hasFile('video')) {
            if (! $request->filled('duration_seconds')) {
                throw ValidationException::withMessages(['duration_seconds' => 'Укажите длительность нового видео.']);
            }

            return Video::create(['file_path' => $this->upload($request, 'video', 'videos', 'local'), 'duration_seconds' => $request->integer('duration_seconds')]);
        }
        if ($existing && $request->filled('duration_seconds')) {
            $existing->update(['duration_seconds' => $request->integer('duration_seconds')]);
        }

        return $existing;
    }

    private function playable(?Video $video): bool
    {
        return $video?->isPlayable() ?? false;
    }

    private function unpublishEmptySeries(Title $title): bool
    {
        if ($title->type !== Title::SERIES || ! $title->is_published) {
            return false;
        }
        $hasVideo = $title->episodes()->published()->with('video')->get()
            ->contains(fn (Episode $episode) => $this->playable($episode->video));
        if ($hasVideo) {
            return false;
        }
        $title->update(['is_published' => false]);

        return true;
    }

    private function cleanVideo(?int $id): void
    {
        if (! $id || Title::where('video_id', $id)->exists() || Episode::where('video_id', $id)->exists()) {
            return;
        }
        if ($video = Video::find($id)) {
            $path = $video->file_path;
            $video->delete();
            $this->deleteFile('local', $path, ['videos/']);
        }
    }

    private function deleteFile(string $disk, ?string $path, array $prefixes): void
    {
        if (! $path || str_contains($path, '..') || str_contains($path, '\\')) {
            return;
        }
        foreach ($prefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                if ($disk === 'public' && (Title::where('poster_path', $path)->orWhere('backdrop_path', $path)->exists() || Episode::where('still_path', $path)->exists())) {
                    return;
                }
                Storage::disk($disk)->delete($path);

                return;
            }
        }
    }

    public function title(Request $request, ?Title $title = null)
    {
        $title ??= new Title;
        $data = $request->validate([
            'type' => ['required', Rule::in(['movie', 'series'])],
            'title' => ['required', 'string', 'max:255'], 'original_title' => ['nullable', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('titles')->ignore($title->id)],
            'description' => ['required', 'string', 'max:50000'],
            'release_year' => ['required', 'integer', 'between:1888,2100'],
            'end_year' => ['nullable', 'integer', 'between:1888,2100', 'gte:release_year'],
            'age_rating' => ['required', Rule::in([0, 6, 12, 16, 18])],
            'genres' => ['nullable', 'array', 'max:100'], 'genres.*' => ['integer', 'distinct', 'exists:genres,id'],
            'countries' => ['nullable', 'array', 'max:100'], 'countries.*' => ['integer', 'distinct', 'exists:countries,id'],
            'actors' => ['nullable', 'string', 'max:15000'], 'directors' => ['nullable', 'string', 'max:15000'],
            'is_featured' => ['nullable', 'boolean'], 'intent' => ['required', Rule::in(['publish', 'draft', 'save', 'unpublish'])],
            'trailer_url' => ['nullable', 'url:http,https', 'max:2048'],
            'poster' => $this->imageRules(), 'backdrop' => $this->imageRules(), ...$this->mediaRules(),
        ]);
        if ($title->exists && $title->type !== $data['type']) {
            throw ValidationException::withMessages(['type' => 'Тип существующего произведения менять нельзя.']);
        }
        if ($title->exists && $title->type === Title::SERIES && $title->episodes()->where('release_date', '<', $data['release_year'].'-01-01')->exists()) {
            throw ValidationException::withMessages(['release_year' => 'Год начала сериала не может быть позже даты выхода его серий.']);
        }
        $oldVideo = $title->video_id;
        $oldPoster = $title->poster_path;
        $oldBackdrop = $title->backdrop_path;
        $people = [];
        foreach (['directors' => 'director', 'actors' => 'actor'] as $field => $role) {
            $names = array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/u', $data[$field] ?? '')))));
            if (count($names) > 100 || collect($names)->contains(fn ($name) => mb_strlen($name) > 150)) {
                throw ValidationException::withMessages([$field => 'Не более 100 имён, каждое до 150 символов.']);
            }
            $people[$role] = $names;
        }
        $this->transaction(function () use ($request, $title, $data, $people) {
            $published = match ($data['intent']) {
                'publish' => true, 'draft','unpublish' => false, default => $title->is_published ?? false
            };
            $video = $data['type'] === 'movie' ? $this->video($request, $title->video) : null;
            if ($published) {
                $ready = $data['type'] === 'movie' ? $this->playable($video) : $title->episodes()->published()->with('video')->get()->contains(fn ($episode) => $this->playable($episode->video));
                if (! $ready) {
                    throw ValidationException::withMessages(['video' => 'Для публикации загрузите видео. У сериала должна быть хотя бы одна опубликованная серия с видео.']);
                }
            }
            $title->fill(collect($data)->only(['type', 'title', 'original_title', 'slug', 'description', 'release_year', 'age_rating', 'trailer_url'])->all());
            $title->end_year = $data['type'] === 'series' ? ($data['end_year'] ?? null) : null;
            $title->is_featured = $request->boolean('is_featured');
            $title->is_published = $published;
            if ($published && ! $title->published_at) {
                $title->published_at = now();
            }
            $title->video_id = $video?->id;
            foreach (['poster' => 'posters', 'backdrop' => 'backdrops'] as $field => $directory) {
                if ($path = $this->upload($request, $field, $directory, 'public')) {
                    $title->{$field.'_path'} = $path;
                }
            }
            $title->save();
            $title->genres()->sync($data['genres'] ?? []);
            $title->countries()->sync($data['countries'] ?? []);
            $title->people()->detach();
            foreach ($people as $role => $names) {
                foreach ($names as $order => $name) {
                    $title->people()->attach(Person::firstOrCreate(['name' => $name])->id, ['role' => $role, 'billing_order' => $order]);
                }
            }
        });
        $this->cleanVideo($oldVideo);
        if ($oldPoster !== $title->poster_path) {
            $this->deleteFile('public', $oldPoster, ['posters/']);
        }
        if ($oldBackdrop !== $title->backdrop_path) {
            $this->deleteFile('public', $oldBackdrop, ['backdrops/']);
        }

        return redirect()->route('admin.titles.edit', $title)->with('status', 'Произведение сохранено.');
    }

    public function destroyTitle(Title $title)
    {
        $videos = $title->episodes()->pluck('video_id')->push($title->video_id);
        $stills = $title->episodes()->pluck('still_path');
        $images = [$title->poster_path, $title->backdrop_path];
        DB::transaction(fn () => $title->delete());
        foreach ($videos as $id) {
            $this->cleanVideo($id);
        }
        foreach ($stills->merge($images) as $path) {
            $this->deleteFile('public', $path, ['posters/', 'backdrops/', 'stills/']);
        }

        return redirect()->route('admin.titles')->with('status', 'Произведение удалено.');
    }

    public function publication(Request $request, Title $title)
    {
        $request->validate(['is_published' => ['required', 'boolean']]);
        $published = $request->boolean('is_published');
        if ($published) {
            $ready = $title->isMovie() ? $this->playable($title->video) : $title->episodes()->published()->with('video')->get()->contains(fn ($episode) => $this->playable($episode->video));
            if (! $ready) {
                throw ValidationException::withMessages(['video' => 'Для публикации необходимо видео фильма или опубликованная серия с видео.']);
            }
        }
        $title->is_published = $published;
        if ($published && ! $title->published_at) {
            $title->published_at = now();
        }
        $title->save();

        return back()->with('status', $published ? 'Произведение опубликовано.' : 'Произведение снято с публикации.');
    }

    private function scope(Title $title, ?Season $season = null, ?Episode $episode = null): void
    {
        abort_unless($title->type === 'series' && (! $season || $season->title_id === $title->id) && (! $episode || $episode->season_id === $season?->id), 404);
    }

    public function season(Request $request, Title $title, ?Season $season = null)
    {
        $this->scope($title, $season);
        $data = $request->validate(['season_number' => ['required', 'integer', 'between:1,65535', Rule::unique('seasons', 'number')->where('title_id', $title->id)->ignore($season?->id)], 'season_name' => ['nullable', 'string', 'max:255'], 'season_description' => ['nullable', 'string', 'max:50000']]);
        $season ??= new Season(['title_id' => $title->id]);
        $season->fill(['number' => $data['season_number'], 'name' => $data['season_name'] ?? null, 'description' => $data['season_description'] ?? null])->save();

        return redirect()->route('admin.titles.seasons', [$title, 'season' => $season->id])->with('status', 'Сезон сохранён.');
    }

    public function destroySeason(Title $title, Season $season)
    {
        $this->scope($title, $season);
        $videos = $season->episodes()->pluck('video_id');
        $stills = $season->episodes()->pluck('still_path');
        $unpublished = DB::transaction(function () use ($season, $title) {
            $season->delete();

            return $this->unpublishEmptySeries($title);
        });
        foreach ($videos as $id) {
            $this->cleanVideo($id);
        }
        foreach ($stills as $path) {
            $this->deleteFile('public', $path, ['stills/']);
        }

        return redirect()->route('admin.titles.seasons', $title)->with('status', 'Сезон удалён вместе с сериями.'.($unpublished ? ' Сериал снят с публикации: доступных серий не осталось.' : ''));
    }

    public function episode(Request $request, Title $title, Season $season, ?Episode $episode = null)
    {
        $this->scope($title, $season, $episode);
        $data = $request->validate(['episode_number' => ['required', 'integer', 'between:1,65535', Rule::unique('episodes', 'number')->where('season_id', $season->id)->ignore($episode?->id)], 'episode_name' => ['nullable', 'string', 'max:255'], 'episode_description' => ['nullable', 'string', 'max:50000'], 'release_date' => ['nullable', 'date', 'after_or_equal:'.$title->release_year.'-01-01'], 'is_published' => ['nullable', 'boolean'], 'still' => $this->imageRules(), ...$this->mediaRules()], ['release_date.after_or_equal' => 'Дата выхода серии не может быть раньше года начала сериала ('.$title->release_year.').']);
        $episode ??= new Episode(['season_id' => $season->id]);
        $oldVideo = $episode->video_id;
        $oldStill = $episode->still_path;
        $unpublished = $this->transaction(function () use ($request, $episode, $data, $title) {
            $video = $this->video($request, $episode->video);
            if ($request->boolean('is_published') && ! $this->playable($video)) {
                throw ValidationException::withMessages(['video' => 'Для публикации серии загрузите видео.']);
            }
            $episode->fill(['number' => $data['episode_number'], 'name' => $data['episode_name'] ?? null, 'description' => $data['episode_description'] ?? null, 'release_date' => $data['release_date'] ?? null, 'video_id' => $video?->id, 'is_published' => $request->boolean('is_published')]);
            if ($episode->is_published && ! $episode->published_at) {
                $episode->published_at = now();
            }
            if ($path = $this->upload($request, 'still', 'stills', 'public')) {
                $episode->still_path = $path;
            }
            $episode->save();

            return $this->unpublishEmptySeries($title);
        });
        $this->cleanVideo($oldVideo);
        if ($oldStill !== $episode->still_path) {
            $this->deleteFile('public', $oldStill, ['stills/']);
        }

        return redirect()->route('admin.titles.seasons', [$title, 'season' => $season->id, 'episode' => $episode->id])->with('status', 'Серия сохранена.'.($unpublished ? ' Сериал снят с публикации: доступных серий не осталось.' : ''));
    }

    public function destroyEpisode(Title $title, Season $season, Episode $episode)
    {
        $this->scope($title, $season, $episode);
        $id = $episode->video_id;
        $still = $episode->still_path;
        $unpublished = DB::transaction(function () use ($episode, $title) {
            $episode->delete();

            return $this->unpublishEmptySeries($title);
        });
        $this->cleanVideo($id);
        $this->deleteFile('public', $still, ['stills/']);

        return redirect()->route('admin.titles.seasons', [$title, 'season' => $season->id])->with('status', 'Серия удалена.'.($unpublished ? ' Сериал снят с публикации: доступных серий не осталось.' : ''));
    }

    public function dictionary(Request $request, string $kind, ?int $id = null)
    {
        abort_unless(in_array($kind, ['genre', 'country'], true), 404);
        $model = $kind === 'genre' ? Genre::class : Country::class;
        $item = $id ? $model::findOrFail($id) : new $model;
        if ($request->isMethod('delete')) {
            $item->delete();

            return back()->with('status', 'Значение удалено.');
        }
        $prefix = $kind.($id ? '_'.$id : '');
        $key = $kind === 'genre' ? 'slug' : 'code';
        if ($kind === 'country') {
            $request->merge([$prefix.'_key' => mb_strtoupper($request->string($prefix.'_key')->toString())]);
        }
        $data = $request->validate([$prefix.'_name' => ['required', 'string', 'max:100', Rule::unique($item->getTable(), 'name')->ignore($id)], $prefix.'_key' => ['required', 'string', $kind === 'genre' ? 'max:100' : 'size:2', $kind === 'genre' ? 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/' : 'regex:/^[A-Z]{2}$/', Rule::unique($item->getTable(), $key)->ignore($id)]], [], [
            $prefix.'_name' => $kind === 'genre' ? 'название жанра' : 'название страны',
            $prefix.'_key' => $kind === 'genre' ? 'адрес жанра' : 'код страны',
        ]);
        $item->fill(['name' => $data[$prefix.'_name'], $key => $data[$prefix.'_key']])->save();

        return back()->with('status', 'Справочник сохранён.');
    }

    public function review(Request $request, Review $review)
    {
        if ($request->isMethod('delete')) {
            $review->delete();
            $message = 'Комментарий удалён.';
        } else {
            $data = $request->validate(['is_visible' => ['required', 'boolean']]);
            Review::withoutTimestamps(fn () => $review->update($data));
            $message = $review->is_visible
                ? 'Видимость комментария восстановлена.'
                : 'Комментарий скрыт.';
        }

        return back()->with('status', $message);
    }

    public function user(Request $request, User $user)
    {
        $request->validate(['is_blocked' => ['required', 'boolean']]);
        DB::transaction(function () use ($request, $user) {
            $admins = User::where('role', 'admin')->where('is_blocked', false)->lockForUpdate()->get();
            $blocked = $request->boolean('is_blocked');
            if ($blocked && ($user->id === $request->user()->id || ($user->isAdmin() && $admins->count() <= 1))) {
                throw ValidationException::withMessages(['is_blocked' => 'Нельзя заблокировать себя или последнего активного администратора.']);
            }
            $user->update(['is_blocked' => $blocked]);
            if ($blocked) {
                $user->forceFill(['remember_token' => null])->save();
                if (config('session.driver') === 'database') {
                    DB::table(config('session.table', 'sessions'))->where('user_id', $user->id)->delete();
                }
            }
        });

        return back()->with('status', 'Статус пользователя изменён.');
    }
}
