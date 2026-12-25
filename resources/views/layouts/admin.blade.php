<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'Административная панель' }} – Specto</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/specto.css') }}?v={{ filemtime(public_path('css/specto.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>

<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar glass glass--card">
            <a href="{{ route('admin.dashboard') }}" class="admin-brand"><img src="{{ asset('assets/icons/logo.svg') }}"
                    alt="" width="38" height="38">Specto</a>
            <span class="admin-label">Админ-панель</span>
            <nav class="admin-nav">
                @foreach ([['admin.dashboard', 'Сводка', 'dashboard'], ['admin.titles', 'Произведения', 'titles'], ['admin.dictionaries', 'Жанры и страны', 'tag'], ['admin.reviews', 'Комментарии', 'reviews'], ['admin.users', 'Пользователи', 'users']] as [$route, $label, $icon])
                    @php($active = request()->routeIs($route, $route . '.*'))
                    @if ($active)
                        <x-admin.button href="{{ route($route) }}" class="admin-nav-link is-active is-current"
                            ><x-admin.icon :name="$icon" />{{ $label }}</x-admin.button>
                    @else
                        <a href="{{ route($route) }}" class="admin-nav-link"><x-admin.icon
                                :name="$icon" />{{ $label }}</a>
                    @endif
                @endforeach
            </nav>
            <div class="admin-sidebar-bottom">
                <div class="admin-user"><img src="{{ auth()->user()->avatarUrl() }}" width="40" height="40"
                        alt="">
                    <div><strong>{{ auth()->user()->username }}</strong><span>Администратор</span></div>
                </div>
                <form action="{{ route('logout') }}" method="post">@csrf<x-admin.button variant="ghost"
                        type="submit"><x-admin.icon name="logout" />Выйти</x-admin.button></form>
            </div>
        </aside>
        <main class="admin-main" id="main-content">
            <header class="admin-heading">
                <div>
                    <h1>{{ $pageTitle }}</h1>
                    <p>{{ $pageLead ?? '' }}</p>
                </div>
                <div class="admin-heading-actions">@yield('actions')</div>
            </header>
            @if (session('status'))
                <p class="admin-notice" role="status">{{ session('status') }}</p>
            @endif
            @if ($errors->any())
                <div class="admin-notice" role="alert"><strong>Проверьте заполнение формы:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
    <script src="{{ asset('js/admin.js') }}?v={{ filemtime(public_path('js/admin.js')) }}" defer></script>
</body>

</html>
