<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Title extends Model
{
    public const MOVIE = 'movie';

    public const SERIES = 'series';

    protected $fillable = [
        'type',
        'title',
        'original_title',
        'slug',
        'description',
        'release_year',
        'end_year',
        'age_rating',
        'poster_path',
        'backdrop_path',
        'trailer_url',
        'video_id',
        'is_published',
        'is_featured',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(Video::class);
    }

    public function seasons(): HasMany
    {
        return $this->hasMany(Season::class)->orderBy('number');
    }

    public function episodes(): HasManyThrough
    {
        return $this->hasManyThrough(Episode::class, Season::class);
    }

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class);
    }

    public function countries(): BelongsToMany
    {
        return $this->belongsToMany(Country::class);
    }

    public function people(): BelongsToMany
    {
        return $this->belongsToMany(Person::class, 'person_title')
            ->withPivot(['role', 'billing_order'])
            ->orderByPivot('billing_order');
    }

    public function personNames(string $role): string
    {
        return $this->people
            ->where('pivot.role', $role)
            ->sortBy('pivot.billing_order')
            ->pluck('name')
            ->join(', ');
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(Favorite::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function isMovie(): bool
    {
        return $this->type === self::MOVIE;
    }

    public function yearLabel(): string
    {
        if ($this->end_year) {
            return $this->release_year.'–'.$this->end_year;
        }

        return (string) $this->release_year;
    }

    public function ratingLabel(): string
    {
        if ($this->ratings_avg_score === null) {
            return 'Нет оценок';
        }

        return number_format((float) $this->ratings_avg_score, 1, ',', '');
    }

    public function hasRating(): bool
    {
        return $this->ratings_avg_score !== null;
    }

    public function ratingTone(): string
    {
        $score = (float) $this->ratings_avg_score;

        if ($score >= 8) {
            return 'high';
        }

        if ($score >= 7) {
            return 'good';
        }

        if ($score >= 5) {
            return 'mid';
        }

        return 'low';
    }

    public function ageLabel(): string
    {
        return $this->age_rating.'+';
    }
}
