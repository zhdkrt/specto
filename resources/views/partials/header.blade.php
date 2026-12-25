<header class="header glass glass--nav">
    <a href="{{ route('home') }}" class="logo">
        <span class="logo-icon"><img src="{{ asset('assets/icons/logo.svg') }}" width="75" height="74"
                alt=""></span>
        <span class="logo-text">Specto</span>
    </a>

    <nav class="nav" id="site-navigation">
        <a href="{{ route('catalog', ['type' => 'movie']) }}"
            @if (request()->routeIs('catalog') && request('type') === 'movie') class="is-current" @endif>Фильмы</a>
        <a href="{{ route('catalog', ['type' => 'series']) }}"
            @if (request()->routeIs('catalog') && request('type') === 'series') class="is-current" @endif>Сериалы</a>
        <a href="{{ route('missing') }}">Подборки</a>
        <a href="{{ route('missing') }}">Новости</a>
        <a href="{{ route('missing') }}">О сервисе</a>
        @if (auth()->user()?->isAdmin())
            <a href="{{ route('admin.dashboard') }}">Админ-панель</a>
        @endif
    </nav>

    <div class="header-actions">
        <form class="search glass--soft" id="site-search" action="{{ route('catalog') }}" method="get" role="search">
            <img class="search-icon" src="{{ asset('assets/icons/search.svg') }}" width="24" height="24"
                alt="">
            <input type="search" name="q" value="{{ is_string(request('q')) ? request('q') : '' }}" placeholder="Поиск">
        </form>
        <button class="header-toggle header-search-toggle" type="button">
            <img src="{{ asset('assets/icons/search.svg') }}" width="24" height="24" alt="">
        </button>
        <a href="{{ auth()->check() ? route('account.continue') : route('login') }}"
            @class(['avatar', 'avatar--guest' => auth()->guest()])>
            <img src="{{ auth()->user()?->avatarUrl() ?? asset('assets/icons/user.svg') }}" width="34"
                height="34" alt="">
        </a>
        <button class="header-toggle header-menu-toggle" type="button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.8" stroke-linecap="round">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>
</header>
