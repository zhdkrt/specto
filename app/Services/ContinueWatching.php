<?php

namespace App\Services;

use App\Models\Episode;
use App\Models\Title;
use App\Models\User;
use App\Models\Video;
use App\Support\ContinueItem;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ContinueWatching
{
    private array $candidates = [];

    public function forget(User $user): void
    {
        unset($this->candidates[$user->id]);
    }

    public function count(User $user): int
    {
        return $this->records($user)->count();
    }

    public function paginate(User $user, ?string $type, int $page, int $perPage = 12): LengthAwarePaginator
    {
        $records = $this->records($user)->when($type, fn ($rows) => $rows->where('type', $type))->values();

        return new LengthAwarePaginator(
            $this->items($records->forPage($page, $perPage)),
            $records->count(),
            $perPage,
            $page,
            ['path' => route('account.continue')],
        );
    }

    public function forTitle(User $user, int $titleId): ?ContinueItem
    {
        return $this->items($this->records($user)->where('title_id', $titleId))->first();
    }

    /** @return Collection<int, ContinueItem> */
    public function forUser(User $user): Collection
    {
        return $this->items($this->records($user));
    }

    private function history(User $user): Builder
    {
        $columns = [
            'wp.id', 'wp.video_id', 'wp.position_seconds', 'wp.completed_at', 'wp.last_watched_at',
            't.id as title_id', 't.type', 'v.file_path', 'v.duration_seconds',
        ];
        $movies = DB::table('watch_progress as wp')
            ->join('videos as v', 'v.id', '=', 'wp.video_id')
            ->join('titles as t', 't.video_id', '=', 'v.id')
            ->where('wp.user_id', $user->id)->where('t.type', Title::MOVIE)
            ->where('t.is_published', true)->where('v.duration_seconds', '>', 0)
            ->select($columns)->selectRaw('NULL as episode_id, NULL as season_number, NULL as episode_number');
        $episodes = DB::table('watch_progress as wp')
            ->join('videos as v', 'v.id', '=', 'wp.video_id')
            ->join('episodes as e', 'e.video_id', '=', 'v.id')
            ->join('seasons as s', 's.id', '=', 'e.season_id')
            ->join('titles as t', 't.id', '=', 's.title_id')
            ->where('wp.user_id', $user->id)->where('t.type', Title::SERIES)
            ->where('t.is_published', true)->where('e.is_published', true)
            ->where('v.duration_seconds', '>', 0)
            ->select($columns)->addSelect('e.id as episode_id', 's.number as season_number', 'e.number as episode_number');

        return $movies->unionAll($episodes);
    }

    private function playable(object $row): bool
    {
        return (new Video([
            'file_path' => $row->file_path,
            'duration_seconds' => $row->duration_seconds,
        ]))->isPlayable();
    }

    private function records(User $user): Collection
    {
        if (isset($this->candidates[$user->id])) {
            return $this->candidates[$user->id];
        }

        $ranked = DB::query()->fromSub($this->history($user), 'history')->select('history.*')
            ->selectRaw('ROW_NUMBER() OVER (PARTITION BY title_id ORDER BY last_watched_at DESC, id DESC) as history_rank');
        $latest = DB::query()->fromSub($ranked, 'ranked')->where('history_rank', 1)
            ->orderByDesc('last_watched_at')->orderByDesc('id');
        $records = collect();

        foreach ($latest->cursor() as $row) {
            $excluded = [];
            while (! $this->playable($row)) {
                $excluded[] = $row->video_id;
                $row = DB::query()->fromSub($this->history($user), 'history')
                    ->where('title_id', $row->title_id)->whereNotIn('video_id', $excluded)
                    ->orderByDesc('last_watched_at')->orderByDesc('id')->first();
                if ($row === null) {
                    break;
                }
            }

            if ($row === null) {
                continue;
            }

            $row->starts_next = false;
            if ($row->completed_at !== null) {
                if ($row->type === Title::MOVIE) {
                    continue;
                }

                $next = $this->nextAfter($row);
                if ($next === null) {
                    continue;
                }

                $row->video_id = $next->video_id;
                $row->episode_id = $next->episode_id;
                $row->file_path = $next->file_path;
                $row->duration_seconds = $next->duration_seconds;
                $row->position_seconds = 0;
                $row->starts_next = true;
            }

            $records->push($row);
        }

        return $this->candidates[$user->id] = $records
            ->sortBy([['last_watched_at', 'desc'], ['id', 'desc']])->values();
    }

    private function nextAfter(object $current): ?object
    {
        $query = DB::table('episodes as e')
            ->join('seasons as s', 's.id', '=', 'e.season_id')
            ->join('videos as v', 'v.id', '=', 'e.video_id')
            ->where('s.title_id', $current->title_id)->where('e.is_published', true)
            ->where('v.duration_seconds', '>', 0)
            ->where(fn ($query) => $query->where('s.number', '>', $current->season_number)
                ->orWhere(fn ($query) => $query->where('s.number', $current->season_number)
                    ->where('e.number', '>', $current->episode_number)))
            ->select('e.id as episode_id', 'e.video_id', 'v.file_path', 'v.duration_seconds')
            ->orderBy('s.number')->orderBy('e.number');

        foreach ($query->cursor() as $row) {
            if ($this->playable($row)) {
                return $row;
            }
        }

        return null;
    }

    /** @return Collection<int, ContinueItem> */
    private function items(Collection $records): Collection
    {
        if ($records->isEmpty()) {
            return collect();
        }

        $titles = Title::whereIn('id', $records->pluck('title_id'))
            ->with(['video', 'genres', 'countries'])->withAvg('ratings', 'score')->get()->keyBy('id');
        $episodes = Episode::whereIn('id', $records->pluck('episode_id')->filter())
            ->with(['season', 'video'])->get()->keyBy('id');

        return $records->map(fn ($row) => new ContinueItem(
            $titles->get($row->title_id),
            $row->episode_id ? $episodes->get($row->episode_id) : null,
            (int) $row->position_seconds,
            (int) $row->duration_seconds,
            $row->starts_next,
        ))->values();
    }
}
