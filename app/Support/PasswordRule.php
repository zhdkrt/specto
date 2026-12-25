<?php

namespace App\Support;

use Illuminate\Validation\Rules\Password;

class PasswordRule
{
    public static function make(): Password
    {
        return Password::min(8)
            ->max(72)
            ->mixedCase()
            ->numbers()
            ->symbols();
    }
}
