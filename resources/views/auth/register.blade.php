@extends('layouts.app', ['bg' => 'register', 'mainClass' => 'auth', 'pageTitle' => 'Регистрация – Specto'])

@section('content')
    <section class="auth-card auth-card--register glass glass--card">
        <a href="{{ route('home') }}" class="logo auth-logo">
            <span class="logo-icon"><img src="{{ asset('assets/icons/logo.svg') }}" width="75" height="74"
                    alt=""></span>
            <span class="logo-text">Specto</span>
        </a>
        <h1 class="auth-title">Регистрация</h1>

        <form class="auth-form" method="post" action="{{ route('register.store') }}">
            @csrf
            <label class="field">
                <span class="field-label"><span class="field-req">*</span> Логин</span>
                <input class="field-input" type="text" name="login" value="{{ old('login') }}"
                    placeholder="Введите Ваш логин" autocomplete="username" required>
                @error('login')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label"><span class="field-req">*</span> Email</span>
                <input class="field-input field-input--email" type="email" name="email" value="{{ old('email') }}"
                    placeholder="Введите Ваш email" autocomplete="email" required>
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label"><span class="field-req">*</span> Пароль</span>
                <input class="field-input" type="password" name="password" placeholder="Введите пароль"
                    autocomplete="new-password" required>
                @error('password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label"><span class="field-req">*</span> Повторите пароль</span>
                <input class="field-input" type="password" name="password_confirmation" placeholder="Введите пароль"
                    autocomplete="new-password" required>
            </label>
            <x-primary-button class="auth-submit">Зарегистрироваться</x-primary-button>
        </form>

        <p class="auth-switch">Уже есть аккаунт? <a href="{{ route('login') }}">Войдите в него</a></p>
    </section>
@endsection
