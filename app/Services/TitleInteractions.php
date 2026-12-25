<?php

namespace App\Services;

use App\Models\Favorite;
use App\Models\Title;
use Illuminate\Support\Collection;

class TitleInteractions
{
    private array $titles = [];

    private array $favorites = [];

    public function prime(Collection $titles): void
    {
        foreach ($titles as $title) {
            $this->titles[$title->id] = $title;
        }

        $userId = auth()->id();
        if ($userId === null) {
            return;
        }

        $ids = $titles->pluck('id')->unique()->reject(fn ($id) => array_key_exists($id, $this->favorites[$userId] ?? []));
        if ($ids->isEmpty()) {
            return;
        }

        $saved = Favorite::where('user_id', $userId)->whereIn('title_id', $ids)->pluck('title_id')->flip();
        foreach ($ids as $id) {
            $this->favorites[$userId][$id] = $saved->has($id);
        }
    }

    public function title(int $id): Title
    {
        return $this->titles[$id] ??= Title::findOrFail($id);
    }

    public function saved(int $id): bool
    {
        $userId = auth()->id();
        if ($userId === null) {
            return false;
        }

        return $this->favorites[$userId][$id] ??= Favorite::where('user_id', $userId)->where('title_id', $id)->exists();
    }

    public function forget(int $id): void
    {
        unset($this->favorites[auth()->id()][$id]);
    }
}
