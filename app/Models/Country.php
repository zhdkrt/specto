<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Country extends Model
{
    protected $fillable = [
        'name',
        'code',
    ];

    public function titles(): BelongsToMany
    {
        return $this->belongsToMany(Title::class);
    }
}
