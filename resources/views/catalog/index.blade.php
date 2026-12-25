@extends('layouts.app', ['bg' => 'films', 'pageTitle' => $heading . ' – Specto'])

@section('content')
    <div class="page-head">
        <h1>{{ $heading }}</h1>
        <p>{{ $lead }}</p>
    </div>

    <form class="filters glass glass--card" action="{{ route('catalog') }}" method="get">
        @foreach (['type', 'q', 'sort'] as $key)
            <input type="hidden" name="{{ $key }}" value="{{ request($key) }}">
        @endforeach
        <label class="filter">
            <span class="filter-label">Страны</span>
            <span class="select">
                <select name="country">
                    <option value="">Все страны</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country->code }}" @selected(request('country') === $country->code)>{{ $country->name }}</option>
                    @endforeach
                </select>
                <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
            </span>
        </label>

        <label class="filter">
            <span class="filter-label">Жанры</span>
            <span class="select">
                <select name="genre">
                    <option value="">Все жанры</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->slug }}" @selected(request('genre') === $genre->slug)>{{ $genre->name }}</option>
                    @endforeach
                </select>
                <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
            </span>
        </label>

        <label class="filter">
            <span class="filter-label">Годы</span>
            <span class="select">
                <select name="year">
                    <option value="">Все годы</option>
                    @foreach ($years as $value => $label)
                        <option value="{{ $value }}" @selected((string) request('year') === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
            </span>
        </label>

        <label class="filter">
            <span class="filter-label">Рейтинг</span>
            <span class="select">
                <select name="rating">
                    <option value="">Любой рейтинг</option>
                    @foreach (\App\Services\CatalogQuery::RATINGS as $value => $label)
                        <option value="{{ $value }}" @selected((string) request('rating') === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
            </span>
        </label>

        <label class="filter">
            <span class="filter-label">Возраст</span>
            <span class="select">
                <select name="age">
                    <option value="">Любой возраст</option>
                    <option value="0" @selected(request('age') === '0')>0+</option>
                    <option value="6" @selected(request('age') === '6')>6+</option>
                    <option value="12" @selected(request('age') === '12')>12+</option>
                    <option value="16" @selected(request('age') === '16')>16+</option>
                    <option value="18" @selected(request('age') === '18')>18+</option>
                </select>
                <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
            </span>
        </label>
        <div class="catalog-filter-actions"><x-primary-button type="submit">Применить</x-primary-button><a
                class="admin-link" href="{{ route('catalog', request()->only('type', 'q')) }}">Сбросить фильтры</a></div>
    </form>

    <nav class="sorts">
        @foreach (\App\Services\CatalogQuery::SORTS as $value => $label)
            <a href="{{ route('catalog', array_merge(request()->except('page'), ['sort' => $value])) }}"
                @class(['sort-btn', 'is-active' => request('sort', 'new') === $value])>{{ $label }}</a>
        @endforeach
    </nav>

    @if ($titles->isEmpty())
        <p class="empty-state">Ничего не найдено. Измените поисковый запрос или параметры фильтрации.</p>
    @else
        <div class="movie-row">
            @foreach ($titles as $title)
                <x-poster :title="$title" />
            @endforeach
        </div>
        {{ $titles->links() }}
    @endif
@endsection
