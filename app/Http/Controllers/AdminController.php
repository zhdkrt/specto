<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\Genre;
use App\Models\Rating;
use App\Models\Review;
use App\Models\Title;
use App\Models\User;
use App\Support\LikePattern;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController
{
    public function dashboard(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'titles' => Title::count(),
                'movies' => Title::where('type', Title::MOVIE)->count(),
                'series' => Title::where('type', Title::SERIES)->count(),
                'users' => User::count(),
                'blocked' => User::where('is_blocked', true)->count(),
                'reviews' => Review::count(),
                'hidden' => Review::where('is_visible', false)->count(),
                'ratings' => Rating::count(),
                'average' => Rating::avg('score'),
            ],
            'titles' => Title::latest()->limit(5)->get(),
            'reviews' => Review::with(['user', 'title'])->latest()->limit(4)->get(),
        ]);
    }

    public function titles(Request $request): View
    {
        $query = Title::with('genres')->latest('updated_at');
        $term = trim($request->string('q')->toString());
        if ($term !== '') {
            $pattern = LikePattern::contains($term);
            $query->where(fn ($q) => $q->whereRaw('title like ? escape ?', [$pattern, '\\'])->orWhereRaw('original_title like ? escape ?', [$pattern, '\\']));
        }
        if (in_array($request->query('type'), [Title::MOVIE, Title::SERIES], true)) {
            $query->where('type', $request->query('type'));
        }
        if (in_array($request->query('status'), ['published', 'draft'], true)) {
            $query->where('is_published', $request->query('status') === 'published');
        }
        if ($request->filled('genre')) {
            $query->whereHas('genres', fn ($q) => $q->where('genres.slug', $request->string('genre')->toString()));
        }

        return view('admin.titles', [
            'titles' => $query->paginate(10)->withQueryString(),
            'genres' => Genre::orderBy('name')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return $this->titleForm(new Title([
            'type' => $request->query('type') === Title::SERIES ? Title::SERIES : Title::MOVIE,
            'age_rating' => 12,
            'is_published' => false,
        ]));
    }

    public function edit(Title $title): View
    {
        return $this->titleForm($title);
    }

    private function titleForm(Title $title): View
    {
        $title->load(['genres', 'countries', 'people', 'video']);

        return view('admin.title-form', [
            'title' => $title,
            'genres' => Genre::orderBy('name')->get(),
            'countries' => Country::orderBy('name')->get(),
        ]);
    }

    public function seasons(Request $request, Title $title): View
    {
        abort_unless($title->type === Title::SERIES, 404);
        $title->load('seasons.episodes.video');
        $season = $request->boolean('new_season') ? null : ($request->filled('season')
            ? $title->seasons->firstWhere('id', (int) $request->query('season'))
            : $title->seasons->first());
        abort_if($request->filled('season') && ! $season, 404);
        $episode = $request->filled('episode') ? $season?->episodes->firstWhere('id', (int) $request->query('episode')) : null;
        abort_if($request->filled('episode') && ! $episode, 404);

        return view('admin.seasons', compact('title', 'season', 'episode'));
    }

    public function dictionaries(): View
    {
        return view('admin.dictionaries', [
            'genres' => Genre::withCount('titles')->orderBy('name')->get(),
            'countries' => Country::withCount('titles')->orderBy('name')->get(),
        ]);
    }

    public function reviews(Request $request): View
    {
        $query = Review::with(['user', 'title'])->latest();
        $term = trim($request->string('q')->toString());
        if ($term !== '') {
            $pattern = LikePattern::contains($term);
            $query->where(fn ($q) => $q->whereRaw('body like ? escape ?', [$pattern, '\\'])
                ->orWhereHas('user', fn ($u) => $u->whereRaw('username like ? escape ?', [$pattern, '\\'])));
        }
        if ($request->filled('title')) {
            $query->where('title_id', $request->string('title')->toString());
        }
        if (in_array($request->query('status'), ['visible', 'hidden'], true)) {
            $query->where('is_visible', $request->query('status') === 'visible');
        }

        return view('admin.reviews', [
            'reviews' => $query->paginate(10)->withQueryString(),
            'titles' => Title::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function users(Request $request): View
    {
        $query = User::latest();
        $term = trim($request->string('q')->toString());
        if ($term !== '') {
            $pattern = LikePattern::contains($term);
            $query->where(fn ($q) => $q->whereRaw('username like ? escape ?', [$pattern, '\\'])->orWhereRaw('email like ? escape ?', [$pattern, '\\']));
        }
        if (in_array($request->query('role'), [User::ROLE_USER, User::ROLE_ADMIN], true)) {
            $query->where('role', $request->query('role'));
        }
        if (in_array($request->query('status'), ['active', 'blocked'], true)) {
            $query->where('is_blocked', $request->query('status') === 'blocked');
        }

        return view('admin.users', ['users' => $query->paginate(10)->withQueryString()]);
    }
}
