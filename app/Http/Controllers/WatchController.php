<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Title;
use App\Models\Video;
use App\Services\AccountActions;
use App\Services\ContinueWatching;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class WatchController
{
    private function selection(Request $request, Title $title, bool $requireVideo = true): array
    {
        app(AccountActions::class)->user();
        abort_unless($title->is_published, 404);
        $episodes = collect();
        $episode = null;
        if ($title->isMovie()) {
            $video = $title->video;
        } else {
            $episodes = $title->episodes()->published()->when($requireVideo, fn ($query) => $query->whereNotNull('video_id'))->with(['video', 'season'])
                ->get()->sortBy([['season.number', 'asc'], ['number', 'asc']])->values();
            if ($request->filled('episode')) {
                $episode = $episodes->firstWhere('id', (int) $request->input('episode'));
                abort_unless($episode, 404);
            } else {
                $resume = app(ContinueWatching::class)->forTitle($request->user(), $title->id);
                $playable = $episodes->filter(fn (Episode $item) => $item->video?->isPlayable());
                $episode = $playable->firstWhere('id', $resume?->episode?->id)
                    ?? $playable->first()
                    ?? $episodes->first();
            }
            $video = $episode?->video;
        }
        abort_if($requireVideo && ! $video, 404);

        return [$video, $episode, $episodes];
    }

    private function path(Video $video): ?string
    {
        return $video->localPath();
    }

    public function show(Request $request, Title $title)
    {
        [$video, $episode, $episodes] = $this->selection($request, $title, false);
        $progress = $video ? $request->user()->watchProgress()->where('video_id', $video->id)->first() : null;
        $index = $episode ? $episodes->search(fn (Episode $item) => $item->id === $episode->id) : false;
        $playable = $episodes->filter(fn (Episode $item) => $item->video?->isPlayable());

        return view('titles.watch', [
            'title' => $title, 'video' => $video, 'episode' => $episode,
            'episodes' => $episodes->filter(fn (Episode $item) => $playable->contains('id', $item->id) || $item->id === $episode?->id)->values(),
            'availableEpisodeIds' => $playable->pluck('id')->all(),
            'previousEpisode' => $index !== false ? $playable->filter(fn ($item, $key) => $key < $index)->last() : null,
            'nextEpisode' => $index !== false ? $playable->filter(fn ($item, $key) => $key > $index)->first() : null,
            'available' => $video?->isPlayable() ?? false,
            'position' => $progress && ! $progress->completed_at ? $progress->position_seconds : 0,
        ]);
    }

    public function stream(Request $request, Title $title)
    {
        [$video] = $this->selection($request, $title);
        $path = $this->path($video);
        abort_unless($path, 404);
        $mime = strtolower(pathinfo($path, PATHINFO_EXTENSION)) === 'webm' ? 'video/webm' : 'video/mp4';

        return response()->file($path, ['Content-Type' => $mime, 'Cache-Control' => 'private, no-store']);
    }

    public function progress(Request $request, Title $title)
    {
        [$video] = $this->selection($request, $title);
        abort_unless($this->path($video), 404);
        $data = $request->validate([
            'position_seconds' => ['required', 'integer', 'min:0', 'max:'.$video->duration_seconds],
            'recorded_at' => ['nullable', 'integer', 'min:0'],
        ]);
        $position = $data['position_seconds'];
        $recordedAt = min($data['recorded_at'] ?? (int) floor(microtime(true) * 1000), (int) floor(microtime(true) * 1000) + 60000);
        $key = 'watch-progress:'.$request->user()->id.':'.$video->id;
        try {
            $saved = Cache::lock($key.':lock', 60)->block(5, function () use ($request, $video, $position, $recordedAt, $key) {
                if ($recordedAt < (int) Cache::get($key, 0)) {
                    return false;
                }

                $request->user()->watchProgress()->updateOrCreate(['video_id' => $video->id], [
                    'position_seconds' => $position,
                    'completed_at' => $video->duration_seconds > 0 && $position >= ceil($video->duration_seconds * .95) ? now() : null,
                    'last_watched_at' => now(),
                ]);
                Cache::put($key, $recordedAt, now()->addDay());

                return true;
            });
        } catch (LockTimeoutException) {
            return response()->json(['saved' => false], 503);
        }
        app(ContinueWatching::class)->forget($request->user());

        return response()->json(['saved' => $saved, 'stale' => ! $saved]);
    }
}
