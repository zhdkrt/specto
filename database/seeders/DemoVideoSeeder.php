<?php

namespace Database\Seeders;

use App\Models\Title;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DemoVideoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $movie = Title::where('type', Title::MOVIE)->where('title', 'История игрушек')->firstOrFail();
            $series = Title::where('type', Title::SERIES)->where('title', 'Шерлок')->firstOrFail();
            $targets = [[$movie, 'toy-story-test']];
            foreach ([1, 2] as $seasonNumber) {
                $season = $series->seasons()->where('number', $seasonNumber)->firstOrFail();
                foreach ([1, 2] as $episodeNumber) {
                    $episode = $season->episodes()->where('number', $episodeNumber)->firstOrFail();
                    $targets[] = [$episode, sprintf('sherlock-s%02de%02d-test', $seasonNumber, $episodeNumber)];
                }
            }
            foreach ($targets as [$target, $slug]) {
                $path = 'videos/demo/'.$slug.'.mp4';
                if (! Storage::disk('local')->exists($path)) {
                    throw new RuntimeException('Сначала выполните python scripts/generate_demo_videos.py: '.$path);
                }
                // Keep any existing video and its viewing history intact.
                if ($target->video_id && $target->video?->file_path !== $path) {
                    $this->command?->warn('Пропущено: уже есть видео у '.$slug);
                    continue;
                }
                $video = Video::firstOrCreate(['file_path' => $path], ['duration_seconds' => 60]);
                $target->update(['video_id' => $video->id]);
                $this->command?->info('Подключено: '.$slug.' (60 секунд)');
            }
        });
    }
}
