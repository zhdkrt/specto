<?php

namespace App\Support;

class Plural
{
    public static function form(int $count, string $one, string $few, string $many): string
    {
        $count = abs($count);
        $lastTwo = $count % 100;

        if ($lastTwo >= 11 && $lastTwo <= 14) {
            return $many;
        }

        return match ($count % 10) {
            1 => $one,
            2, 3, 4 => $few,
            default => $many,
        };
    }
}
