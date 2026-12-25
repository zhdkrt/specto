@extends('layouts.app', ['bg' => 'login', 'mainClass' => 'auth', 'pageTitle' => 'Вход – Specto'])

@section('content')
    <section class="auth-card glass glass--card">
        <a href="{{ route('home') }}" class="logo auth-logo">
            <span class="logo-icon"><img src="{{ asset('assets/icons/logo.svg') }}" width="75" height="74"
                    alt=""></span>
            <span class="logo-text">Specto</span>
        </a>
        <h1 class="auth-title">Вход</h1>

        <form class="auth-form" method="post" action="{{ route('login.store') }}">
            @csrf
            <label class="field">
                <span class="field-label">Логин</span>
                <input class="field-input" type="text" name="login" value="{{ old('login') }}"
                    placeholder="Введите Ваш логин" autocomplete="username" required>
                @error('login')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label">Пароль</span>
                <input class="field-input" type="password" name="password" placeholder="Введите Ваш пароль"
                    autocomplete="current-password" required>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <a href="{{ route('missing') }}" class="auth-forgot">Забыли пароль?</a>
            <x-primary-button class="auth-submit">Войти</x-primary-button>
        </form>

        <p class="auth-switch">Ещё нет аккаунта? <a href="{{ route('register') }}">Создайте его</a></p>
    </section>
@endsection
