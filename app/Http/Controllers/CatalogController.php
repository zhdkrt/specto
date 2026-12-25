<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Genre;
use App\Models\Title;
use App\Services\CatalogQuery;
use App\Services\TitleInteractions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class CatalogController
{
    public function __invoke(Request $request, CatalogQuery $catalog): View
    {
        $rules = array_fill_keys(['q', 'type', 'sort', 'country', 'genre', 'year', 'age', 'rating'], ['nullable', 'string', 'max:1000']);
        $rules['page'] = ['nullable', 'integer', 'min:1'];
        abort_if(Validator::make($request->query(), $rules)->fails(), 400, 'Некорректные параметры каталога.');

        $type = $request->string('type')->toString();

        $titles = Title::query()
            ->published()
            ->with(['genres', 'countries', 'video']);

        $catalog->apply($titles, $request);
        $page = $titles->paginate(12)->withQueryString();
        app(TitleInteractions::class)->prime($page->getCollection());

        return view('catalog.index', [
            'titles' => $page,
            'genres' => Genre::query()->orderBy('name')->get(),
            'countries' => Country::query()->orderBy('name')->get(),
            'heading' => match ($type) {
                Title::SERIES => 'Сериалы', Title::MOVIE => 'Фильмы', default => 'Каталог'
            },
            'years' => collect(Title::published()->distinct()->pluck('release_year')->mapWithKeys(fn ($year) => [(string) $year => (string) $year])->all() + CatalogQuery::YEARS)
                ->sortByDesc(function ($label, $value) {
                    return $value === 'before-2010' ? 2009 : (int) last(explode('-', (string) $value));
                })->all(),
            'lead' => match ($type) {
                Title::SERIES => 'Сериалы разных жанров',
                Title::MOVIE => 'Фильмы разных жанров',
                default => 'Фильмы и сериалы разных жанров',
            },
        ]);
    }
}
