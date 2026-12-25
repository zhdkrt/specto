<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController
{
    public function showLogin(Request $request): View
    {
        $redirect = $request->query('redirect');
        if (is_string($redirect) && ! str_contains($redirect, '\\') && ! preg_match('/[\x00-\x20\x7f]/', $redirect)) {
            $target = parse_url($redirect);
            $origin = parse_url(url('/'));

            if ($target !== false && isset($target['scheme'], $target['host'])
                && ! isset($target['user']) && ! isset($target['pass'])
                && in_array(strtolower($target['scheme']), ['http', 'https'], true)
                && strtolower($target['scheme']) === strtolower($origin['scheme'])
                && strtolower($target['host']) === strtolower($origin['host'])
                && ($target['port'] ?? (strtolower($target['scheme']) === 'https' ? 443 : 80))
                    === ($origin['port'] ?? (strtolower($origin['scheme']) === 'https' ? 443 : 80))) {
                redirect()->setIntendedUrl($redirect);
            }
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        if ($request->user()->isAdmin()) {
            $request->session()->forget('url.intended');

            return redirect()->route('admin.dashboard');
        }

        return redirect()->intended(route('account.continue'));
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::query()->create([
            'username' => $request->string('login')->toString(),
            'email' => $request->string('email')->toString(),
            'password' => $request->string('password')->toString(),
            'role' => User::ROLE_USER,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('account.continue'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
