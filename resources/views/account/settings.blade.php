@extends('layouts.account', ['bg' => 'cab-profile', 'pageTitle' => 'Настройки – Specto'])

@section('account')
    <div class="account-settings">
        <form id="profile-form" class="review-form glass glass--card settings-card" method="post"
            action="{{ route('account.profile.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <h3>Профиль</h3>
            <label class="field">
                <span class="field-label">Имя</span>
                <input class="field-input" type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                    maxlength="100" placeholder="Если пусто, показываем логин">
                @error('name', 'profile')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label">Email</span>
                <input class="field-input" type="email" name="email" value="{{ old('email', auth()->user()->email) }}"
                    required>
                @error('email', 'profile')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label">Аватар</span>
                <input class="field-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp">
                @error('avatar', 'profile')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <p class="field-hint">JPG, PNG или WebP, до 2 МБ.</p>
            @if (auth()->user()->avatar_path)
                <label class="account-checkbox"><input type="checkbox" name="remove_avatar" value="1">Удалить текущий
                    аватар</label>
            @endif
            <x-primary-button>Сохранить профиль</x-primary-button>
        </form>

        <form id="password-form" class="review-form glass glass--card settings-card" method="post"
            action="{{ route('account.password.update') }}">
            @csrf
            @method('PUT')
            <h3>Пароль</h3>
            <label class="field">
                <span class="field-label">Текущий пароль</span>
                <input class="field-input" type="password" name="current_password" autocomplete="current-password" required>
                @error('current_password', 'password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label">Новый пароль</span>
                <input class="field-input" type="password" name="password" autocomplete="new-password" required>
                <span class="field-hint">Не короче 8 символов: заглавная и строчная буквы, цифра и специальный
                    символ.</span>
                @error('password', 'password')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </label>
            <label class="field">
                <span class="field-label">Повторите пароль</span>
                <input class="field-input" type="password" name="password_confirmation" autocomplete="new-password"
                    required>
            </label>
            <x-primary-button>Сменить пароль</x-primary-button>
        </form>

        <form class="settings-logout" method="post" action="{{ route('logout') }}">
            @csrf
            <x-primary-button>Выйти</x-primary-button>
        </form>
    </div>
@endsection
