<?php

namespace Database\Seeders;

use App\Models\Country;
use App\Models\Episode;
use App\Models\Genre;
use App\Models\Person;
use App\Models\Season;
use App\Models\Title;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $genres = collect([
            ['name' => 'Боевик', 'slug' => 'boevik'],
            ['name' => 'Драма', 'slug' => 'drama'],
            ['name' => 'Детектив', 'slug' => 'detektiv'],
            ['name' => 'Триллер', 'slug' => 'triller'],
            ['name' => 'Фантастика', 'slug' => 'fantastika'],
            ['name' => 'Комедия', 'slug' => 'komediya'],
            ['name' => 'Криминал', 'slug' => 'kriminal'],
        ])->mapWithKeys(fn (array $row) => [$row['slug'] => Genre::query()->create($row)]);

        $countries = collect([
            ['name' => 'Россия', 'code' => 'RU'],
            ['name' => 'США', 'code' => 'US'],
            ['name' => 'Великобритания', 'code' => 'GB'],
            ['name' => 'Франция', 'code' => 'FR'],
            ['name' => 'Южная Корея', 'code' => 'KR'],
        ])->mapWithKeys(fn (array $row) => [$row['code'] => Country::query()->create($row)]);

        $this->user('admin', 'admin@specto.local', User::ROLE_ADMIN);
        $this->user('zhdk', 'zhdk@specto.local');
        $this->user('marina', 'marina@specto.local', name: 'Марина');
        $this->user('blocked', 'blocked@specto.local', blocked: true);

        $letter = $this->movie([
            'title' => 'Побег из Шоушенка',
            'original_title' => 'The Shawshank Redemption',
            'slug' => 'pobeg-iz-shoushenka',
            'description' => 'Банкира Энди Дюфрейна сажают в Шоушенк пожизненно за убийство жены, которого он не совершал. За двадцать лет он и контрабандист Ред выстраивают дружбу, а за стеной тюрьмы Энди тихо готовит собственный выход.',
            'release_year' => 1994,
            'age_rating' => 16,
            'director' => 'Фрэнк Дарабонт',
            'cast' => 'Тим Роббинс, Морган Фриман',
            'is_featured' => true,
            'published_at' => Carbon::parse('2026-10-20 10:00:00'),
            'duration' => 8520,
        ], ['drama'], ['US'], $genres, $countries);

        $north = $this->movie([
            'title' => 'Сталкер',
            'original_title' => 'Stalker',
            'slug' => 'stalker',
            'description' => 'Проводник ведёт Писателя и Профессора через запретную Зону к комнате, где исполняется желание. Чем ближе комната, тем яснее, что испытание устроено не для карты, а для самих путников.',
            'release_year' => 1979,
            'age_rating' => 16,
            'director' => 'Андрей Тарковский',
            'cast' => 'Александр Кайдановский, Алиса Фрейндлих',
            'is_featured' => true,
            'published_at' => Carbon::parse('2026-09-02 10:00:00'),
            'duration' => 9660,
        ], ['fantastika', 'drama'], ['RU'], $genres, $countries);

        $night = $this->movie([
            'title' => 'Тёмный рыцарь',
            'original_title' => 'The Dark Knight',
            'slug' => 'temnyj-rycar',
            'description' => 'Бэтмен и комиссар Гордон пытаются удержать Готэм, пока Джокер предлагает городу выбирать между страхом и правилами. Каждый публичный ход Джокера проверяет, чем герои готовы пожертвовать.',
            'release_year' => 2008,
            'age_rating' => 16,
            'director' => 'Кристофер Нолан',
            'cast' => 'Кристиан Бэйл, Хит Леджер',
            'published_at' => Carbon::parse('2026-08-14 10:00:00'),
            'duration' => 9120,
        ], ['boevik'], ['US'], $genres, $countries);

        $glass = $this->movie([
            'title' => 'Амели',
            'original_title' => 'Le Fabuleux Destin d\'Amélie Poulain',
            'slug' => 'ameli',
            'description' => 'Скромная официантка Амели решает тайно устраивать чужие судьбы в Монмартре. Чужие счастливые концы даются ей легче, чем собственное признание соседу по фотобудке.',
            'release_year' => 2001,
            'age_rating' => 12,
            'director' => 'Жан-Пьер Жёне',
            'cast' => 'Одри Тоту, Матьё Кассовиц',
            'published_at' => Carbon::parse('2026-06-01 10:00:00'),
            'duration' => 7320,
        ], ['komediya', 'drama'], ['FR'], $genres, $countries);

        $harbor = $this->movie([
            'title' => 'Убийство в «Восточном экспрессе»',
            'original_title' => 'Murder on the Orient Express',
            'slug' => 'vostochnyj-ekspress',
            'description' => 'Пуаро едет в «Восточном экспрессе», когда поезд застревает в снегу, а один пассажир оказывается убит. У каждого в вагоне есть мотив, и версии не складываются, пока детектив не соединяет их в одну.',
            'release_year' => 2017,
            'age_rating' => 16,
            'director' => 'Кеннет Брана',
            'cast' => 'Кеннет Брана, Пенелопа Крус, Мишель Пфайффер',
            'published_at' => Carbon::parse('2026-04-18 10:00:00'),
            'duration' => 6840,
        ], ['detektiv'], ['GB'], $genres, $countries);

        $this->movie([
            'title' => 'Летят журавли',
            'original_title' => 'The Cranes Are Flying',
            'slug' => 'letyat-zhuravli',
            'description' => 'Вероника провожает Бориса на фронт и теряет его в первые дни войны. Фильм держит камеру на её лице: любовь здесь не пережидает беду, а ломается вместе с городом.',
            'release_year' => 1957,
            'age_rating' => 12,
            'director' => 'Михаил Калатозов',
            'cast' => 'Татьяна Самойлова, Алексей Баталов',
            'published_at' => Carbon::parse('2026-03-03 10:00:00'),
            'duration' => 5820,
        ], ['drama'], ['RU'], $genres, $countries);

        $shadows = $this->movie([
            'title' => 'Паразиты',
            'original_title' => 'Parasite',
            'slug' => 'parazity',
            'description' => 'Семья Ки по очереди нанимается в дом богачей Пак, притворяясь незнакомыми специалистами. План выглядит безобидным, пока два мира не встречаются в одном подвале.',
            'release_year' => 2019,
            'age_rating' => 18,
            'director' => 'Пон Чжун Хо',
            'cast' => 'Сон Кан Хо, Чхве У Сик, Пак Со Дам',
            'published_at' => Carbon::parse('2026-05-11 10:00:00'),
            'duration' => 7920,
        ], ['triller', 'kriminal'], ['KR'], $genres, $countries);

        $house = $this->movie([
            'title' => 'Маленький принц',
            'original_title' => 'The Little Prince',
            'slug' => 'malenkiy-princ',
            'description' => 'Девочку готовят к взрослой жизни по минутному расписанию, пока сосед не показывает ей историю мальчика с другой планеты. Их дружба сбивает расписание и возвращает смысл соседскому дому.',
            'release_year' => 2015,
            'age_rating' => 6,
            'director' => 'Марк Осборн',
            'cast' => 'Джефф Бриджес, Маккензи Фой',
            'published_at' => Carbon::parse('2026-02-09 10:00:00'),
            'duration' => 6480,
        ], ['drama'], ['FR'], $genres, $countries);

        $yard = $this->movie([
            'title' => 'Морозко',
            'original_title' => 'Morozko',
            'slug' => 'morozko',
            'description' => 'Падчерицу Настеньку отправляют в зимний лес, и Морозко проверяет не морозом, а характером. Мачеха готовит родную дочь к той же встрече и просчитывается.',
            'release_year' => 1964,
            'age_rating' => 0,
            'director' => 'Александр Роу',
            'cast' => 'Наталья Седых, Александр Хвыля',
            'published_at' => Carbon::parse('2026-01-15 10:00:00'),
            'duration' => 5040,
        ], ['komediya'], ['RU'], $genres, $countries);

        Title::query()->create([
            'type' => Title::MOVIE,
            'title' => 'Черновик на полке',
            'original_title' => 'Shelf Draft',
            'slug' => 'chernovik-na-polke',
            'description' => 'Неопубликованный черновик без постера и видео.',
            'release_year' => 2024,
            'age_rating' => 12,
            'is_published' => false,
            'is_featured' => false,
        ]);

        $shift = $this->series([
            'title' => 'Во все тяжкие',
            'original_title' => 'Breaking Bad',
            'slug' => 'vo-vse-tyazhkie',
            'description' => 'Школьный учитель химии Уолтер Уайт узнаёт о раке и начинает варить метамфетамин вместе с бывшим учеником. С каждой партией он всё меньше похож на человека, который хотел только оплатить лечение.',
            'release_year' => 2008,
            'end_year' => 2013,
            'age_rating' => 18,
            'director' => 'Винс Гиллиган',
            'cast' => 'Брайан Крэнстон, Аарон Пол',
            'published_at' => Carbon::parse('2026-07-21 10:00:00'),
        ], ['kriminal', 'triller'], ['US'], [[
            'number' => 1,
            'name' => 'Первый сезон',
            'episodes' => [
                ['number' => 1, 'name' => 'Пилот', 'duration' => 3480],
                ['number' => 2, 'name' => 'Кот в мешке', 'duration' => 2880],
                ['number' => 3, 'name' => 'И мешок в реке', 'duration' => 2880],
            ],
        ]], $genres, $countries);

        $river = $this->series([
            'title' => 'Корона',
            'original_title' => 'The Crown',
            'slug' => 'korona',
            'description' => 'Сериал идёт следом за Елизаветой II от коронации до поздних лет правления. Личные решения королевы каждый раз упираются в протокол, кабинет министров и ожидание страны.',
            'release_year' => 2016,
            'end_year' => 2023,
            'age_rating' => 16,
            'director' => 'Питер Морган',
            'cast' => 'Клэр Фой, Мэтт Смит',
            'published_at' => Carbon::parse('2026-05-28 10:00:00'),
        ], ['drama'], ['GB'], [
            [
                'number' => 1,
                'name' => 'Елизавета',
                'episodes' => [
                    ['number' => 1, 'name' => 'Волфертон', 'duration' => 3480],
                    ['number' => 2, 'name' => 'Гайд-парк', 'duration' => 3300],
                ],
            ],
            [
                'number' => 2,
                'name' => 'Второй сезон',
                'episodes' => [
                    ['number' => 1, 'name' => 'Злоключение', 'duration' => 3240],
                ],
            ],
        ], $genres, $countries);

        $line = $this->series([
            'title' => 'Игра в кальмара',
            'original_title' => 'Squid Game',
            'slug' => 'igra-v-kalmara',
            'description' => 'Сотни должников соглашаются на детские игры, где победитель получает огромный приз, а проигравший выбывает навсегда. Сон Ги Хун приходит за деньгами и быстро понимает цену каждого раунда.',
            'release_year' => 2021,
            'end_year' => 2025,
            'age_rating' => 18,
            'director' => 'Хван Дон Хёк',
            'cast' => 'Ли Джон Джэ, Пак Хэ Су',
            'published_at' => Carbon::parse('2026-06-19 10:00:00'),
        ], ['triller', 'drama'], ['KR'], [[
            'number' => 1,
            'episodes' => [
                ['number' => 1, 'name' => 'Красный свет, зелёный свет', 'duration' => 3600],
                ['number' => 2, 'name' => 'Ад', 'duration' => 3780],
            ],
        ]], $genres, $countries);
    }

    private function user(string $username, string $email, string $role = User::ROLE_USER, ?string $name = null, bool $blocked = false): User
    {
        return User::query()->create([
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'password' => 'Specto#123',
            'role' => $role,
            'is_blocked' => $blocked,
        ]);
    }

    private function movie(array $data, array $genreSlugs, array $countryCodes, $genres, $countries): Title
    {
        $video = Video::query()->create([
            'file_path' => 'videos/'.$data['slug'].'.mp4',
            'duration_seconds' => $data['duration'],
        ]);

        $title = Title::query()->create([
            'type' => Title::MOVIE,
            'title' => $data['title'],
            'original_title' => $data['original_title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'release_year' => $data['release_year'],
            'age_rating' => $data['age_rating'],
            'video_id' => $video->id,
            'poster_path' => $this->posterPath($data['slug']),
            'backdrop_path' => ($data['is_featured'] ?? false) ? 'backdrops/'.$data['slug'].'.jpg' : null,
            'is_published' => true,
            'is_featured' => $data['is_featured'] ?? false,
            'published_at' => $data['published_at'],
        ]);

        $this->attach($title, $genreSlugs, $countryCodes, $genres, $countries);
        $this->attachPeople($title, $data['director'], $data['cast']);

        return $title;
    }

    private function series(array $data, array $genreSlugs, array $countryCodes, array $seasons, $genres, $countries): Title
    {
        $title = Title::query()->create([
            'type' => Title::SERIES,
            'title' => $data['title'],
            'original_title' => $data['original_title'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'release_year' => $data['release_year'],
            'end_year' => $data['end_year'] ?? null,
            'age_rating' => $data['age_rating'],
            'poster_path' => $this->posterPath($data['slug']),
            'is_published' => true,
            'is_featured' => false,
            'published_at' => $data['published_at'],
        ]);

        foreach ($seasons as $seasonData) {
            $season = Season::query()->create([
                'title_id' => $title->id,
                'number' => $seasonData['number'],
                'name' => $seasonData['name'] ?? null,
            ]);

            foreach ($seasonData['episodes'] as $episodeData) {
                $video = Video::query()->create([
                    'file_path' => 'videos/'.$data['slug'].'-s'.$seasonData['number'].'e'.$episodeData['number'].'.mp4',
                    'duration_seconds' => $episodeData['duration'],
                ]);

                Episode::query()->create([
                    'season_id' => $season->id,
                    'number' => $episodeData['number'],
                    'name' => $episodeData['name'],
                    'video_id' => $video->id,
                    'is_published' => true,
                    'published_at' => $data['published_at'],
                ]);
            }
        }

        $this->attach($title, $genreSlugs, $countryCodes, $genres, $countries);
        $this->attachPeople($title, $data['director'], $data['cast']);

        return $title->fresh(['seasons.episodes.video']);
    }

    private function attach(Title $title, array $genreSlugs, array $countryCodes, $genres, $countries): void
    {
        $title->genres()->sync(collect($genreSlugs)->map(fn (string $slug) => $genres[$slug]->id));
        $title->countries()->sync(collect($countryCodes)->map(fn (string $code) => $countries[$code]->id));
    }

    private function attachPeople(Title $title, ?string $director, ?string $cast): void
    {
        if (filled($director)) {
            $person = Person::query()->firstOrCreate(['name' => trim($director)]);
            $title->people()->attach($person->id, [
                'role' => Person::DIRECTOR,
                'billing_order' => 0,
            ]);
        }

        $names = array_values(array_filter(array_map(trim(...), explode(',', (string) $cast))));

        foreach ($names as $order => $name) {
            $person = Person::query()->firstOrCreate(['name' => $name]);
            $title->people()->attach($person->id, [
                'role' => Person::ACTOR,
                'billing_order' => $order,
            ]);
        }
    }

    private function posterPath(string $slug): ?string
    {
        foreach (['png', 'jpg', 'jpeg', 'webp'] as $extension) {
            $relative = 'posters/'.$slug.'.'.$extension;

            if (is_file(public_path('storage/'.$relative))) {
                return $relative;
            }
        }

        return null;
    }
}
