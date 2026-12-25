<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle ?? 'Specto – кино и сериалы' }}</title>
    @include('partials.favicon')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ filemtime(public_path('css/styles.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/specto.css') }}?v={{ filemtime(public_path('css/specto.css')) }}">
    <link rel="stylesheet"
        href="{{ asset('css/responsive.css') }}?v={{ filemtime(public_path('css/responsive.css')) }}">
    @stack('styles')
    @livewireStyles
</head>

<body>
    @include('partials.background')

    <div class="page">
        @include('partials.header')

        <main class="{{ $mainClass ?? '' }}">
            @if (session('status'))
                <p class="form-status">{{ session('status') }}</p>
            @endif
            @yield('content')
        </main>

        @include('partials.footer')
    </div>
    <script src="{{ asset('js/site.js') }}?v={{ filemtime(public_path('js/site.js')) }}" defer></script>
    @livewireScripts
    @stack('scripts')
</body>

</html>
