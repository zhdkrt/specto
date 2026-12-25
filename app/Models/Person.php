<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Person extends Model
{
    public const DIRECTOR = 'director';

    public const ACTOR = 'actor';

    protected $fillable = [
        'name',
    ];

    public function titles(): BelongsToMany
    {
        return $this->belongsToMany(Title::class, 'person_title')
            ->withPivot(['role', 'billing_order']);
    }
}
