<?php

namespace Database\Seeders;

use App\Models\Title;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoCommunitySeeder extends Seeder
{
    public const PASSWORD = 'SpectoDemo2026!';

    private const USERS = [
        'demo_alex' => 'Алексей', 'demo_maria' => 'Мария',
        'demo_ivan' => 'Иван', 'demo_anna' => 'Анна',
        'demo_dmitry' => 'Дмитрий', 'demo_elena' => 'Елена',
        'demo_max' => 'Максим', 'demo_olga' => 'Ольга',
        'demo_pavel' => 'Павел', 'demo_daria' => 'Дарья',
        'demo_sergey' => 'Сергей', 'demo_alina' => 'Алина',
        'demo_roman' => 'Роман', 'demo_irina' => 'Ирина',
        'demo_nikita' => 'Никита', 'demo_sofia' => 'София',
    ];

    private const COMMENTS = [
        'История увлекла с первых минут. Особенно понравилось, как постепенно раскрываются характеры героев. После финала хочется ещё раз обсудить отдельные сцены.',
        'Сильная сторона этой истории – атмосфера и внимание к деталям. Некоторые моменты хочется пересмотреть, чтобы заметить то, что упустил в первый раз.',
        'Хороший выбор для спокойного вечера. Сюжет понятный, персонажи запоминаются, а развязка оставляет приятное впечатление.',
        'Понравилась работа актёров и музыкальное сопровождение. В середине темп немного замедляется, но ближе к финалу история снова захватывает.',
        'Ожидания были высокими, и впечатления получились смешанными. Есть яркие сцены, хотя некоторые сюжетные решения показались слишком предсказуемыми.',
        'Не всё оказалось близко лично мне, но постановку хочется отметить отдельно. Видно, сколько внимания уделено визуальной стороне и настроению каждой сцены.',
        'Для меня это прежде всего история о людях и их выборе. Больше всего запомнились диалоги и то, как меняются отношения между персонажами.',
        'Смотрится легко, несмотря на серьёзные темы. Понравилось, что авторы оставляют пространство для собственного мнения, а не объясняют каждую деталь.',
        'Начало показалось неспешным, зато дальше стало заметно интереснее. Финальные сцены хорошо связывают события и объясняют поступки героев.',
        'Удачное сочетание интересного сюжета и выразительной картинки. После просмотра осталось несколько вопросов, но именно это делает обсуждение интереснее.',
        'Больше всего впечатлила эмоциональная сторона истории. Персонажам сопереживаешь, даже когда не согласен с их решениями.',
        'Есть моменты, которые запоминаются надолго. В целом впечатление положительное, хотя отдельные эпизоды я бы сделал короче.',
        'Решил посмотреть по рекомендации друзей и не пожалел. Хорошо работает настроение, а герои не теряются на фоне основных событий.',
        'Необычная подача знакомых тем. Понравилось наблюдать за мелкими деталями: к концу становится ясно, почему им уделяли столько внимания.',
        'Хочется отметить аккуратную постановку и продуманную последовательность событий. История удерживает внимание без постоянных неожиданных поворотов.',
        'Впечатления скорее сдержанные: некоторые сцены понравились, но не все персонажи показались убедительными. При этом финал получился выразительным.',
    ];

    public function run(): void
    {
        $titles = Title::published()->orderBy('id')->get();
        if ($titles->isEmpty()) {
            throw new RuntimeException('Сначала добавьте фильмы и сериалы в каталог.');
        }
        $videos = Video::with(['movie', 'episode.season.title'])->orderBy('id')->get()
            ->filter(fn (Video $video) => $video->isPlayable()
                && ($video->movie?->is_published || ($video->episode?->is_published && $video->episode->season->title->is_published)))
            ->values();
        $anchors = ['istoriya-igr', 'sherlok'];
        $counts = ['users' => 0, 'ratings' => 0, 'reviews' => 0, 'favorites' => 0, 'progress' => 0, 'skipped_users' => 0];

        DB::transaction(function () use ($titles, $videos, $anchors, &$counts) {
            foreach (array_keys(self::USERS) as $userIndex => $username) {
                $email = $username.'@example.test';
                // Never touch an existing account, even if its demo login matches.
                if (User::where('username', $username)->orWhere('email', $email)->exists()) {
                    $counts['skipped_users']++;
                    continue;
                }
                $user = User::create([
                    'username' => $username, 'name' => self::USERS[$username].' · демо',
                    'email' => $email, 'password' => self::PASSWORD,
                    'role' => User::ROLE_USER, 'is_blocked' => false,
                ]);
                $counts['users']++;
                foreach ($titles as $titleIndex => $title) {
                    $date = now()->subDays(2 + (($userIndex * 5 + $titleIndex * 3) % 40))->subMinutes($userIndex * 13 + $titleIndex);
                    $score = 4 + (crc32($username.'|'.$title->slug) % 7);
                    $user->ratings()->create(['title_id' => $title->id, 'score' => $score, 'created_at' => $date, 'updated_at' => $date]);
                    $counts['ratings']++;

                    if ($userIndex === 0 || ($titleIndex + $userIndex) % 3 === 0 || in_array($title->slug, $anchors, true)) {
                        $variants = $score >= 8 ? [0, 1, 2, 6, 7, 9, 10, 12, 13, 14] : ($score <= 5 ? [4, 5, 15] : [3, 8, 11]);
                        $text = self::COMMENTS[$variants[($titleIndex * 7 + $userIndex) % count($variants)]];
                        if ($title->type === Title::SERIES) {
                            $text .= ' Сезоны и серии удобно выбирать отдельно; к этой истории ещё вернусь.';
                        }
                        $user->reviews()->create([
                            'title_id' => $title->id, 'body' => $text,
                            'is_visible' => ! ($userIndex === 0 && $titleIndex === 2),
                            'created_at' => $date,
                            'updated_at' => $userIndex === 0 && $titleIndex === 3 ? $date->copy()->addHours(2) : $date,
                        ]);
                        $counts['reviews']++;
                    }
                    if (($userIndex === 0 && $titleIndex < 15) || ($userIndex > 0 && ($titleIndex + $userIndex) % 4 === 0) || in_array($title->slug, $anchors, true)) {
                        $user->favorites()->create(['title_id' => $title->id, 'created_at' => $date, 'updated_at' => $date]);
                        $counts['favorites']++;
                    }
                }
                foreach ($videos as $videoIndex => $video) {
                    // Different viewer groups make popularity counts non-uniform.
                    if ($userIndex !== 0 && $userIndex > 7 + ($videoIndex % 8)) {
                        continue;
                    }
                    $finished = $userIndex > 0 && ($userIndex + $videoIndex) % 5 === 0;
                    $position = $finished ? $video->duration_seconds : min($video->duration_seconds - 1, max(0, (int) floor($video->duration_seconds * (20 + (($userIndex * 11 + $videoIndex * 7) % 60)) / 100)));
                    $watchedAt = now()->subHours(2 + $userIndex)->subMinutes(count($videos) - $videoIndex);
                    $user->watchProgress()->create([
                        'video_id' => $video->id, 'position_seconds' => $position,
                        'completed_at' => $finished ? $watchedAt : null,
                        'last_watched_at' => $watchedAt, 'created_at' => $watchedAt, 'updated_at' => $watchedAt,
                    ]);
                    $counts['progress']++;
                }
            }
        });
        $this->command?->info(json_encode($counts, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
    }
}
