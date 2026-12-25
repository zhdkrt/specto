<?php

namespace App\Http\Controllers;

use App\Models\Title;
use App\Models\WatchProgress;
use App\Services\TitleInteractions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController
{
    public function __invoke(): View
    {
        $data = [
            'featured' => $this->featured(),
            'newest' => $this->titles()->orderByDesc('published_at')->limit(4)->get(),
            'best' => $this->titles()->whereHas('ratings')->orderByDesc('ratings_avg_score')->limit(4)->get(),
            'popular' => $this->titles()
                ->orderByDesc($this->watchersCount())
                ->orderByDesc('published_at')
                ->limit(4)
                ->get(),
        ];
        app(TitleInteractions::class)->prime(collect([$data['featured']])->filter()
            ->concat($data['newest'])->concat($data['best'])->concat($data['popular'])->unique('id'));

        return view('home', $data);
    }

    private function titles(): Builder
    {
        return Title::query()
            ->published()
            ->with(['genres', 'countries', 'video'])
            ->withAvg('ratings', 'score');
    }

    private function featured(): ?Title
    {
        return $this->titles()->where('is_featured', true)->orderByDesc('published_at')->first()
            ?? $this->titles()->orderByDesc('published_at')->first();
    }

    private function watchersCount(): Builder
    {
        return WatchProgress::query()
            ->selectRaw('count(distinct user_id)')
            ->where(function (Builder $query) {
                $query->whereColumn('watch_progress.video_id', 'titles.video_id')
                    ->orWhereIn('watch_progress.video_id', function ($sub) {
                        $sub->select('episodes.video_id')
                            ->from('episodes')
                            ->join('seasons', 'seasons.id', '=', 'episodes.season_id')
                            ->whereColumn('seasons.title_id', 'titles.id')
                            ->whereNotNull('episodes.video_id');
                    });
            });
    }
}
