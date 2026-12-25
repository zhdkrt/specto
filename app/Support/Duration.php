<?php

namespace App\Support;

class Duration
{
    public static function precise(int $seconds): string
    {
        $seconds = max(0, $seconds);

        return intdiv($seconds, 3600).'ч '.intdiv($seconds % 3600, 60).'м '.($seconds % 60).'с';
    }

    public static function label(?int $seconds): ?string
    {
        if ($seconds === null) {
            return null;
        }

        if ($seconds < 60) {
            return $seconds.' с';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if ($hours > 0) {
            return $hours.' ч '.$minutes.' мин';
        }

        return $minutes.' мин';
    }

    public static function chip(?int $seconds): ?string
    {
        if ($seconds === null) {
            return null;
        }

        if ($seconds < 60) {
            return $seconds.' с';
        }

        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);

        if ($hours > 0) {
            return $hours.' ч '.$minutes.' мин';
        }

        return $minutes.' мин';
    }
}
