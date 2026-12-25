@extends('layouts.app', ['bg' => 'film', 'pageTitle' => $title->title . ' – Specto'])

@section('content')
    <section class="film">
        <div class="film-poster">
            @if ($title->poster_path)
                <img src="{{ asset('storage/' . $title->poster_path) }}" alt="{{ $title->title }}">
            @else
                <span class="poster-fallback">{{ mb_substr($title->title, 0, 1) }}</span>
            @endif
        </div>

        <div class="film-info">
            <h1 class="film-title">{{ $title->title }}</h1>

            <ul class="film-chips">
                <li class="chip"><livewire:title-rating :title-id="$title->id" /></li>
                @if ($title->isMovie() && $title->video)
                    <li class="chip chip--wide">{{ \App\Support\Duration::chip($title->video->duration_seconds) }}</li>
                @endif
                @if ($title->countries->isNotEmpty())
                    <li class="chip">{{ $title->countries->pluck('name')->join(', ') }}</li>
                @endif
                <li class="chip">{{ $title->yearLabel() }}</li>
                <li class="chip" title="Возрастная категория">{{ $title->age_rating }}+</li>
            </ul>

            @if ($title->genres->isNotEmpty())
                <div class="film-genres">
                    @foreach ($title->genres as $genre)
                        <a href="{{ route('catalog', ['type' => $title->type, 'genre' => $genre->slug]) }}"
                            @class(['genre', 'genre--wide' => $loop->first])>{{ $genre->name }}</a>
                    @endforeach
                </div>
            @endif

            <p class="film-desc">{{ $title->description }}</p>

            @php
                $directors = $title->personNames(\App\Models\Person::DIRECTOR);
                $actors = $title->personNames(\App\Models\Person::ACTOR);
            @endphp
            @if ($directors !== '' || $actors !== '')
                <div class="film-people">
                    @if ($directors !== '')
                        <div class="person">
                            <p>
                                <span class="person-role">Режиссёр</span>
                                <span class="person-name">{{ $directors }}</span>
                            </p>
                        </div>
                    @endif
                    @if ($actors !== '')
                        <div class="person">
                            <p>
                                <span class="person-role person-role--cast">В главных ролях</span>
                                <span class="person-name">{{ $actors }}</span>
                            </p>
                        </div>
                    @endif
                </div>
            @endif

            <div class="film-actions">
                <x-primary-button :href="route('titles.watch', $title)">Смотреть</x-primary-button>
                <livewire:favorite-button :title-id="$title->id" />
            </div>
        </div>
    </section>

    @unless ($title->isMovie())
        <section class="season-list">
            <h2 class="film-block-title">Сезоны и серии</h2>
            @forelse ($title->seasons->filter(fn ($season) => $season->episodes->isNotEmpty()) as $season)
                <details class="season-block glass glass--card">
                    <summary class="season-summary">
                        <h3 class="season-caption"><span>Сезон {{ $season->number }}</span>
                            @if ($season->name)
                                <span class="season-subtitle">{{ $season->name }}</span>
                            @endif
                        </h3>
                        <span class="season-count">Серий: {{ $season->episodes->count() }}</span>
                        <img class="season-chevron" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
                    </summary>
                    @if ($season->description)
                        <p class="season-description">{{ $season->description }}</p>
                    @endif
                    <ol class="season-episodes">
                        @foreach ($season->episodes as $episode)
                            <li>
                                <a class="episode-row"
                                    href="{{ route('titles.watch', ['title' => $title, 'episode' => $episode->id]) }}">
                                    <span class="episode-number">{{ str_pad($episode->number, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="episode-info"><strong
                                            class="episode-name">{{ $episode->displayName() }}</strong><span
                                            class="episode-meta">
                                            @if ($episode->release_date)
                                                <time
                                                    datetime="{{ $episode->release_date->toDateString() }}">{{ $episode->release_date->format('d.m.Y') }}</time>
                                                @endif @if ($episode->video)
                                                <span>{{ \App\Support\Duration::label($episode->video->duration_seconds) }}</span>@else<span>Видео
                                                        пока недоступно</span>
                                                @endif
                                        </span></span>
                                    <span class="episode-play icon-btn icon-btn--glyph"><img
                                            src="{{ asset('assets/icons/play-fill.svg') }}" alt=""></span>
                                </a>
                            </li>
                        @endforeach
                    </ol>
                </details>
            @empty
                <p class="empty-state">Опубликованных серий пока нет.</p>
            @endforelse
        </section>
    @endunless

    @if ($title->trailer_url && in_array(parse_url($title->trailer_url, PHP_URL_SCHEME), ['http', 'https'], true))
        <section id="trailers">
            <h2 class="film-block-title trailers-title">Трейлер</h2>
            <div class="trailers"><a href="{{ $title->trailer_url }}" class="trailer" target="_blank"
                    rel="noopener noreferrer"><span class="trailer-play"><img
                            src="{{ asset('assets/icons/play-circle-1.svg') }}" alt=""><img
                            class="trailer-play-icon" src="{{ asset('assets/icons/play.svg') }}"
                            alt=""></span><span class="trailer-label">Смотреть трейлер</span></a></div>
        </section>
    @endif

    <livewire:title-opinion :title-id="$title->id" />

    <section class="similar">
        <h2 class="film-block-title similar-title">{{ $title->isMovie() ? 'Похожие фильмы' : 'Похожие сериалы' }}</h2>
        @if ($similar->isNotEmpty())
            <div class="movie-row">
                @foreach ($similar as $item)
                    <x-poster :title="$item" />
                @endforeach
            </div>
        @else
            <p class="empty-state">Похожих произведений пока нет.</p>
        @endif
    </section>


@endsection
