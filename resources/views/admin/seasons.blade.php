@extends('layouts.admin', ['pageTitle' => $title->title, 'pageLead' => 'Редактирование произведения · Сериал'])
@section('actions')
    <x-admin.status :active="$title->is_published" /><x-admin.button variant="ghost" href="{{ route('admin.titles') }}"><x-admin.icon
            name="back" />К списку</x-admin.button>
@endsection
@section('content')
    <nav class="admin-tabs"><a href="{{ route('admin.titles.edit', $title) }}">Основное</a><a
            class="is-current" href="{{ route('admin.titles.seasons', $title) }}">Сезоны и серии</a></nav>
    <div class="admin-season-layout">
        <section class="admin-panel admin-season-nav glass glass--card">
            <div class="admin-section-heading">
                <h2>Сезоны</h2><a class="admin-link"
                    href="{{ route('admin.titles.seasons', [$title, 'new_season' => 1]) }}">+ Добавить</a>
            </div>
            @forelse($title->seasons as $item)
                <a href="{{ route('admin.titles.seasons', [$title, 'season' => $item->id]) }}"
                    @class([
                        'admin-season-link',
                        'is-active' => $season?->id === $item->id,
                    ])><strong>{{ $item->displayName() }}</strong><span>{{ $item->episodes->count() }}
                    {{ \App\Support\Plural::form($item->episodes->count(), 'серия', 'серии', 'серий') }}</span></a>@empty<p class="admin-empty">Сезонов пока нет.</p>
            @endforelse
        </section>
        <div class="admin-stack">
            <form class="admin-panel admin-form-panel glass glass--card"
                action="{{ $season ? route('admin.seasons.update', [$title, $season]) : route('admin.seasons.store', $title) }}"
                method="post">@csrf @if ($season)
                    @method('put')
                @endif
                <h2>
                    {{ $season ? 'Сезон ' . $season->number . ' · настройки' : 'Новый сезон' }}</h2>
                <div class="admin-fields-two"><x-admin.field label="Номер *" name="season_number" :value="$season?->number ?? $title->seasons->max('number') + 1"
                        type="number" min="1" required /><x-admin.field label="Название" name="season_name"
                        :value="$season?->name" /></div><x-admin.field label="Описание" name="season_description"
                    :value="$season?->description" type="textarea" rows="2" />
                <div class="admin-form-actions"><x-admin.button type="submit">Сохранить сезон</x-admin.button>
                    @if ($season)
                        <x-admin.button variant="danger" type="submit" form="delete-season">Удалить сезон</x-admin.button>
                    @endif
                </div>
            </form>
            @if ($season)
                <section class="admin-panel admin-table-panel glass glass--card">
                    <div class="admin-section-heading admin-table-heading">
                        <h2>Серии · Сезон {{ $season->number }}</h2><x-admin.button variant="ghost"
                            href="{{ route('admin.titles.seasons', [$title, 'season' => $season->id]) }}#episode-editor">+
                            Добавить серию</x-admin.button>
                    </div>
                    <div class="admin-table-scroll" tabindex="0">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>№</th>
                                    <th>Название</th>
                                    <th>Выход</th>
                                    <th>Видео</th>
                                    <th>Статус</th>
                                    <th>Действия</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($season->episodes as $item)
                                    <tr>
                                        <td>{{ $item->number }}</td>
                                        <td>{{ $item->displayName() }}</td>
                                        <td>{{ $item->release_date?->format('d.m.Y') ?? '–' }}</td>
                                        <td>
                                            @if ($item->video)
                                                {{ basename($item->video->file_path) }}
                                                <x-admin.status :active="$item->video->isPlayable()" yes="Загружено" no="Файл недоступен" />
                                            @else
                                                Нет видео
                                            @endif
                                        </td>
                                        <td><x-admin.status :active="$item->is_published" /></td>
                                        <td><a class="icon-btn icon-btn--glyph admin-icon-button"
                                                href="{{ route('admin.titles.seasons', [$title, 'season' => $season->id, 'episode' => $item->id]) }}#episode-editor"><x-admin.icon
                                                    name="edit" /></a></td>
                                </tr>@empty<tr>
                                        <td colspan="6" class="admin-empty">В этом сезоне пока нет серий.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
                <form class="admin-panel admin-form-panel glass glass--card" id="episode-editor" method="post"
                    enctype="multipart/form-data"
                    action="{{ $episode ? route('admin.episodes.update', [$title, $season, $episode]) : route('admin.episodes.store', [$title, $season]) }}">
                    @csrf @if ($episode)
                        @method('put')
                    @endif
                    <h2>
                        {{ $episode ? 'Серия ' . $episode->number . ' · редактирование' : 'Новая серия' }}</h2>
                    <div class="admin-fields-two"><x-admin.field label="Номер *" name="episode_number" :value="$episode?->number ?? $season->episodes->max('number') + 1"
                            type="number" min="1" required /><x-admin.field label="Дата выхода" name="release_date"
                            :value="$episode?->release_date?->format('Y-m-d')" type="date" :min="$title->release_year . '-01-01'" /></div><x-admin.field label="Название" name="episode_name"
                        :value="$episode?->name" /><x-admin.field label="Описание" name="episode_description" :value="$episode?->description"
                        type="textarea" rows="3" />
                    @if ($episode?->still_path)
                        <img class="admin-episode-still" src="{{ asset('storage/' . $episode->still_path) }}"
                            alt="Кадр серии">
                    @endif
                    <x-admin.field label="Кадр серии" name="still" type="file"
                        accept="image/jpeg,image/png,image/webp" />
                    <h3>Видеофайл серии</h3>@include('admin.partials.video', ['video' => $episode?->video])<input type="hidden" name="is_published"
                        value="0"><label class="admin-checkbox"><input type="checkbox" name="is_published"
                            value="1" @checked(old('is_published', $episode?->is_published))>Серия опубликована</label>
                    <div class="admin-form-actions"><x-admin.button type="submit">Сохранить</x-admin.button>
                        @if ($episode)
                            <x-admin.button variant="danger" type="submit" form="delete-episode">Удалить
                                серию</x-admin.button>
                        @endif
                    </div>
                </form>
            @endif
        </div>
    </div>
    @if ($season)
        <form id="delete-season" method="post" action="{{ route('admin.seasons.destroy', [$title, $season]) }}"
            title="Удалить сезон вместе со всеми сериями и файлами?">@csrf @method('delete')</form>
    @endif
    @if ($episode)
        <form id="delete-episode" method="post"
            action="{{ route('admin.episodes.destroy', [$title, $season, $episode]) }}"
            title="Удалить серию и её видео?">@csrf @method('delete')</form>
    @endif
@endsection
