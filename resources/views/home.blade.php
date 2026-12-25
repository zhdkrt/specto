@extends('layouts.app')

@section('content')
    @if ($featured)
        <section class="hero glass glass--card">
            @if ($featured->backdrop_path)
                <img class="hero-img" src="{{ asset('storage/' . $featured->backdrop_path) }}" alt="">
            @endif
            <div class="hero-content">
                <h1 class="hero-title">{{ $featured->title }}</h1>
                <p class="hero-meta">
                    <span class="hero-year">{{ $featured->yearLabel() }}</span>
                    <span>{{ $featured->genres->pluck('name')->join(', ') }}</span>
                </p>
                <p class="hero-desc">{{ $featured->description }}</p>
                <div class="hero-actions">
                    <x-primary-button :href="route('titles.watch', $featured)">Смотреть сейчас</x-primary-button>
                    <x-primary-button variant="ghost" :href="route('titles.show', $featured)">Подробнее</x-primary-button>
                </div>
            </div>
        </section>
    @endif

    <section class="promo glass glass--card">
        <div class="promo-text">
            <h2>Всё лучшее – в подписке Specto Pro</h2>
            <p>Смотрите тысячи фильмов и сериалов в 4K качестве без рекламы. Первый месяц бесплатно.</p>
        </div>
        <x-primary-button :href="route('missing')">Оформить подписку</x-primary-button>
    </section>

    @include('partials.row', [
        'id' => 'movies',
        'heading' => 'Новинки',
        'lead' => 'Недавно добавленные фильмы и сериалы',
        'titles' => $newest,
        'badge' => true,
    ])
    @include('partials.row', [
        'id' => 'series',
        'heading' => 'Лучшее по оценкам',
        'lead' => 'Фильмы и сериалы с самыми высокими оценками пользователей',
        'titles' => $best,
    ])
    @include('partials.row', [
        'id' => 'popular',
        'heading' => 'Популярное',
        'lead' => 'Популярное среди зрителей Specto',
        'titles' => $popular,
    ])

    <section class="catalog collections" id="collections">
        <div class="section-head">
            <h2>Подборки</h2>
            <p>Тематические коллекции для любого настроения</p>
        </div>
        <div class="collections-grid">
            <a href="{{ route('missing') }}" class="collection-card glass glass--card">
                <div class="collection-media"><img src="{{ asset('assets/images/collection-thrillers.png') }}"
                        alt="" loading="lazy"></div>
                <div class="collection-body">
                    <h3>Лучшие триллеры</h3>
                    <div class="collection-desc">
                        <p>Откройте для себя подборку из лучших триллеров всех времён. Фильмы, которые держат в напряжении
                            до последних секунд, собраны для тех, кто любит интригу, психологическое давление и неожиданные
                            развязки.</p>
                    </div>
                    <span class="collection-link">Смотреть подборку</span>
                </div>
            </a>
            <a href="{{ route('missing') }}" class="collection-card glass glass--card">
                <div class="collection-media"><img src="{{ asset('assets/images/collection-detectives.png') }}"
                        alt="" loading="lazy"></div>
                <div class="collection-body">
                    <h3>Лучшие детективы</h3>
                    <div class="collection-desc">
                        <p>Откройте для себя коллекцию лучших детективов, где каждая история – это головоломка. Фильмы с
                            запутанными расследованиями, харизматичными сыщиками и развязками, которые меняют взгляд на весь
                            сюжет.</p>
                    </div>
                    <span class="collection-link">Смотреть подборку</span>
                </div>
            </a>
            <a href="{{ route('missing') }}" class="collection-card glass glass--card">
                <div class="collection-media"><img src="{{ asset('assets/images/collection-top-200.png') }}" alt=""
                        loading="lazy"></div>
                <div class="collection-body">
                    <h3>Лучшие боевики</h3>
                    <div class="collection-desc">
                        <p>Познакомьтесь с коллекцией лучших боевиков, где каждая минута – это драйв и адреналин. Зрелищные
                            сцены, харизматичные герои и напряжённый экшен собраны для тех, кто ценит динамичное кино.</p>
                    </div>
                    <span class="collection-link">Смотреть подборку</span>
                </div>
            </a>
        </div>
    </section>
@endsection
