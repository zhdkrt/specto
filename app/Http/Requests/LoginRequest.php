<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }

    public function authenticate(): void
    {
        $user = User::query()->where('username', $this->string('login')->toString())->first();

        if (! $user || ! Hash::check($this->string('password')->toString(), $user->password)) {
            throw ValidationException::withMessages([
                'login' => 'Неверный логин или пароль.',
            ]);
        }

        if ($user->is_blocked) {
            throw ValidationException::withMessages([
                'login' => 'Аккаунт заблокирован.',
            ]);
        }

        Auth::login($user);
        $this->session()->regenerate();
    }
}
