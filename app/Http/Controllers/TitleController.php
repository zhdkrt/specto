<?php

namespace App\Http\Controllers;

use App\Http\Requests\OpinionRequest;
use App\Models\Title;
use App\Services\AccountActions;
use App\Services\TitleInteractions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TitleController
{
    public function show(Title $title): View
    {
        abort_unless($title->is_published, 404);

        $title->load([
            'genres',
            'countries',
            'people',
            'video',
            'seasons.episodes' => fn ($query) => $query->published()->with('video')->orderBy('number'),
        ]);

        $title->loadAvg('ratings', 'score');

        $similar = Title::query()
            ->published()
            ->where('id', '!=', $title->id)
            ->where('type', $title->type)
            ->when(
                $title->genres->isNotEmpty(),
                fn ($query) => $query->whereHas(
                    'genres',
                    fn ($genres) => $genres->whereIn('genres.id', $title->genres->pluck('id')),
                ),
            )
            ->with(['genres', 'countries', 'video'])
            ->withAvg('ratings', 'score')
            ->orderByDesc('ratings_avg_score')
            ->limit(4)
            ->get();

        app(TitleInteractions::class)->prime(collect([$title])->concat($similar));

        return view('titles.show', [
            'title' => $title,
            'similar' => $similar,
        ]);
    }

    public function favorite(Request $request, Title $title): RedirectResponse
    {
        app(AccountActions::class)->favorite($title);

        return back();
    }

    public function opinion(OpinionRequest $request, Title $title): RedirectResponse
    {
        app(AccountActions::class)->opinion($title, $request->validated());

        return back()->with('status', 'Ваше мнение сохранено.');
    }

    public function clearRating(Request $request, Title $title): RedirectResponse
    {
        app(AccountActions::class)->user()->ratings()->where('title_id', $title->id)->delete();

        return back()->with('status', 'Оценка удалена.');
    }
}
