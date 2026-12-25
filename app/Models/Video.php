<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Video extends Model
{
    protected $fillable = [
        'file_path',
        'duration_seconds',
    ];

    public function localPath(): ?string
    {
        $root = realpath(Storage::disk('local')->path(''));
        $path = realpath(Storage::disk('local')->path($this->file_path));

        return $root && $path && str_starts_with($path, $root.DIRECTORY_SEPARATOR) && is_file($path) ? $path : null;
    }

    public function isPlayable(): bool
    {
        return $this->duration_seconds > 0 && $this->localPath() !== null;
    }

    public function movie(): HasOne
    {
        return $this->hasOne(Title::class);
    }

    public function episode(): HasOne
    {
        return $this->hasOne(Episode::class);
    }

    public function watchProgress(): HasMany
    {
        return $this->hasMany(WatchProgress::class);
    }
}
