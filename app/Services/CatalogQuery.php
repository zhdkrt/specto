<?php

namespace App\Services;

use App\Models\Rating;
use App\Models\Title;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CatalogQuery
{
    public const SORTS = [
        'new' => 'Сначала новые',
        'year' => 'Год по убыванию',
        'title' => 'Название от А до Я',
        'rating' => 'Оценка по убыванию',
    ];

    public const YEARS = [
        '2026' => '2026',
        '2025' => '2025',
        '2024' => '2024',
        '2020-2023' => '2020–2023',
        '2010-2019' => '2010–2019',
        'before-2010' => 'До 2010',
    ];

    public const RATINGS = [
        '9' => 'От 9',
        '8' => 'От 8',
        '7' => 'От 7',
        '6' => 'От 6',
    ];

    public function apply(Builder $query, Request $request): Builder
    {
        $type = $request->string('type')->toString();
        if (in_array($type, [Title::MOVIE, Title::SERIES], true)) {
            $query->where('type', $type);
        }

        $term = trim($request->string('q')->toString());
        if ($term !== '') {
            $like = '%'.$this->escapeLike($term).'%';
            $query->where(function (Builder $inner) use ($like) {
                $inner->whereRaw('title like ? escape ?', [$like, '\\'])
                    ->orWhereRaw('original_title like ? escape ?', [$like, '\\']);
            });
        }

        if ($request->filled('country')) {
            $query->whereHas('countries', fn ($q) => $q->where('code', $request->string('country')->toString()));
        }
        if ($request->filled('genre')) {
            $query->whereHas('genres', fn ($q) => $q->where('slug', $request->string('genre')->toString()));
        }
        $year = $request->string('year')->toString();
        if (preg_match('/^\d{4}$/', $year)) {
            $query->where('release_year', (int) $year);
        } elseif (preg_match('/^(\d{4})-(\d{4})$/', $year, $range)) {
            $query->whereBetween('release_year', [(int) $range[1], (int) $range[2]]);
        } elseif ($year === 'before-2010') {
            $query->where('release_year', '<', 2010);
        }
        if ($request->filled('age') && in_array($request->string('age')->toString(), ['0', '6', '12', '16', '18'], true)) {
            $query->where('age_rating', '<=', (int) $request->input('age'));
        }
        if (array_key_exists($request->string('rating')->toString(), self::RATINGS)) {
            $query->where(Rating::selectRaw('avg(score)')->whereColumn('ratings.title_id', 'titles.id'), '>=', (int) $request->input('rating'));
        }
        $query->withAvg('ratings', 'score');
        $this->applySort($query, $request->string('sort')->toString());

        return $query;
    }

    private function applySort(Builder $query, string $sort): void
    {
        match ($sort) {
            'year' => $query->orderByDesc('release_year')->orderBy('title'),
            'title' => $query->orderBy('title'),
            'rating' => $query
                ->orderByRaw('ratings_avg_score is null')
                ->orderByDesc('ratings_avg_score')
                ->orderBy('title'),
            default => $query->orderByDesc('published_at')->orderByDesc('titles.id'),
        };
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
