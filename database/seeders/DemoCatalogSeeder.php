<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Person;
use App\Models\Season;
use App\Models\Title;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoCatalogSeeder extends Seeder
{
    protected string $dataFile = 'catalog-demo.json';

    public function run(): void
    {
        $path = database_path('data/'.$this->dataFile);
        if (! is_file($path)) {
            throw new RuntimeException('Не найден снимок каталога: '.$path);
        }
        $data = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        foreach ($data['titles'] as $row) {
            $poster = $row['poster_path'];
            if (! preg_match('#^posters/(?:demo|kinopoisk-demo)/[a-z0-9-]+\.jpg$#', $poster) || ! Storage::disk('public')->exists($poster)) {
                throw new RuntimeException('Не найден постер: '.$poster);
            }
        }
        $counts = ['movies' => 0, 'series' => 0, 'seasons' => 0, 'episodes' => 0, 'skipped' => 0];
        DB::transaction(function () use ($data, &$counts) {
            foreach ($data['titles'] as $row) {
                // Preserve manually edited cards and all user activity on repeated imports.
                $exists = Title::where('slug', $row['slug'])->orWhere('original_title', $row['original_title'])->orWhere('title', $row['title'])->exists();
                if ($exists) {
                    $counts['skipped']++;

                    continue;
                }
                $title = Title::create([
                    ...collect($row)->only(['slug', 'title', 'original_title', 'type', 'release_year', 'end_year', 'age_rating', 'description', 'poster_path'])->all(),
                    'is_published' => true, 'is_featured' => false, 'published_at' => now(),
                ]);
                $counts[$row['type'] === Title::MOVIE ? 'movies' : 'series']++;
                foreach ($row['genres'] as $slug) {
                    $name = $data['genres'][$slug];
                    $genre = Genre::where('slug', $slug)->orWhere('name', $name)->first() ?? Genre::create(['slug' => $slug, 'name' => $name]);
                    $title->genres()->syncWithoutDetaching([$genre->id]);
                }
                foreach ($row['countries'] as [$code, $name]) {
                    $country = Country::where('code', $code)->orWhere('name', $name)->first() ?? Country::create(['code' => $code, 'name' => $name]);
                    $title->countries()->syncWithoutDetaching([$country->id]);
                }
                foreach (['directors' => Person::DIRECTOR, 'actors' => Person::ACTOR] as $field => $role) {
                    foreach (array_values(array_unique($row[$field])) as $order => $name) {
                        $person = Person::firstOrCreate(['name' => $name]);
                        $title->people()->attach($person->id, ['role' => $role, 'billing_order' => $order]);
                    }
                }
                foreach ($row['seasons'] as $seasonData) {
                    $season = Season::create(['title_id' => $title->id, 'number' => $seasonData['number'], 'name' => $seasonData['name'], 'description' => $seasonData['description']]);
                    $counts['seasons']++;
                    foreach ($seasonData['episodes'] as $episodeData) {
                        Episode::create([...$episodeData, 'season_id' => $season->id, 'is_published' => true, 'published_at' => now()]);
                        $counts['episodes']++;
                    }
                }
            }
        });
        $this->command?->info('Добавлено: '.$counts['movies'].' фильмов, '.$counts['series'].' сериалов, '.$counts['seasons'].' сезонов, '.$counts['episodes'].' серий. Уже существующих карточек пропущено: '.$counts['skipped'].'. Видео и данные пользователей не изменены.');
    }
}
