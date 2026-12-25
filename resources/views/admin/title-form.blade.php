@extends('layouts.admin', ['pageTitle' => $title->exists ? $title->title : 'Новое произведение', 'pageLead' => $title->exists ? 'Редактирование произведения · ' . ($title->isMovie() ? 'Фильм' : 'Сериал') : 'Добавление фильма или сериала'])
@section('actions')
    <x-admin.status :active="$title->is_published" /><x-admin.button variant="ghost" href="{{ route('admin.titles') }}"><x-admin.icon
            name="back" />К списку</x-admin.button>
@endsection
@section('content')
    @if ($title->exists && !$title->isMovie())
        <nav class="admin-tabs"><a class="is-current"
                href="{{ route('admin.titles.edit', $title) }}">Основное</a><a
                href="{{ route('admin.titles.seasons', $title) }}">Сезоны и серии</a></nav>
    @endif
    <form class="admin-editor js-admin-title-form" 
        action="{{ $title->exists ? route('admin.titles.update', $title) : route('admin.titles.store') }}" method="post"
        enctype="multipart/form-data">@csrf @if ($title->exists)
            @method('put')<input type="hidden" name="type" value="{{ $title->type }}">
        @endif
        <input type="hidden" name="genres" value=""><input type="hidden" name="countries" value="">
        <div class="admin-stack">
            <section class="admin-panel admin-form-panel glass glass--card">
                <h2>Основное</h2>
                <label class="field"><span class="field-label">Тип произведения</span><select class="field-input js-title-type"
                        name="type"  @disabled($title->exists)>
                        <option value="movie" @selected(old('type', $title->type) === 'movie')>Фильм</option>
                        <option value="series" @selected(old('type', $title->type) === 'series')>Сериал</option>
                    </select></label>
                <x-admin.field label="Название *" name="title" :value="$title->title" required maxlength="255" />
                <x-admin.field label="Оригинальное название" name="original_title" :value="$title->original_title" maxlength="255" />
                <x-admin.field label="Slug (адрес в URL) *" name="slug" :value="$title->slug" required maxlength="255"
                    placeholder="nazvanie-proizvedeniya" />
                <x-admin.field label="Описание *" name="description" :value="$title->description" type="textarea" required
                    rows="6" />
                <div class="admin-fields-three">
                    <x-admin.field label="Год выпуска *" name="release_year" :value="$title->release_year" type="number" min="1888"
                        max="2100" required />
                    <div class="js-series-only" @if ($title->isMovie()) hidden @endif><x-admin.field
                            label="Год завершения" name="end_year" :value="$title->end_year" type="number" min="1888"
                            max="2100" /></div>
                    <label class="field"><span class="field-label">Возрастная категория *</span><select class="field-input"
                            name="age_rating" required>
                            @foreach ([0, 6, 12, 16, 18] as $age)
                                <option value="{{ $age }}" @selected((int) old('age_rating', $title->age_rating) === $age)>{{ $age }}+
                                </option>
                            @endforeach
                        </select>
                    </label>
                </div>
                <fieldset class="admin-choices">
                    <legend>Жанры</legend>
                    @forelse($genres as $genre)
                        <label class="admin-choice"><input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                            @checked(in_array($genre->id, (array) old('genres', $title->genres->modelKeys())))><span>{{ $genre->name }}</span></label>@empty<p
                            class="admin-muted">Сначала добавьте жанры в справочник.</p>
                    @endforelse
                </fieldset>
                <fieldset class="admin-choices">
                    <legend>Страны</legend>
                    @forelse($countries as $country)
                        <label class="admin-choice"><input type="checkbox" name="countries[]" value="{{ $country->id }}"
                            @checked(in_array($country->id, (array) old('countries', $title->countries->modelKeys())))><span>{{ $country->name }}</span></label>@empty<p
                            class="admin-muted">Сначала добавьте страны в справочник.</p>
                    @endforelse
                </fieldset>
                <x-admin.field label="Режиссёры – по одному имени в строке" name="directors" :value="$title->people
                    ->where('pivot.role', 'director')
                    ->pluck('name')
                    ->join(PHP_EOL)"
                    type="textarea" rows="2" />
                <x-admin.field label="В главных ролях – по одному имени в строке, в порядке показа" name="actors"
                    :value="$title->people
                        ->where('pivot.role', 'actor')
                        ->pluck('name')
                        ->join(PHP_EOL)" type="textarea" rows="3" />
                <input type="hidden" name="is_featured" value="0"><label class="admin-checkbox"><input type="checkbox"
                        name="is_featured" value="1" @checked(old('is_featured', $title->is_featured))>Кандидат для главного баннера на
                    главной</label>
            </section>
            <section class="admin-panel admin-form-panel glass glass--card js-movie-only" 
                @if (!$title->isMovie()) hidden @endif>
                <h2>Видеофайл фильма</h2>
                @include('admin.partials.video', ['video' => $title->video])
            </section>
        </div>
        <aside class="admin-stack">
            <section class="admin-panel admin-form-panel glass glass--card">
                <h2>Публикация</h2>
                <p class="admin-muted js-series-only" >Сначала сохраните сериал как черновик. Во вкладке «Сезоны и серии»
                    добавьте сезон и хотя бы одну опубликованную серию с видео, затем опубликуйте сериал.</p>
                <div>
                    <p class="admin-muted">Статус</p><x-admin.status :active="$title->is_published" />
                </div>
                <p class="admin-muted">
                    {{ $title->is_published ? 'Карточка доступна в публичном каталоге.' : 'Карточка не видна посетителям до публикации.' }}
                </p>
                @if ($title->published_at)
                    <p class="admin-muted">Первая публикация: {{ $title->published_at->format('d.m.Y H:i') }}</p>
                @endif
                <x-admin.button type="submit" name="intent"
                    value="{{ $title->is_published ? 'save' : 'publish' }}">{{ $title->is_published ? 'Сохранить изменения' : 'Опубликовать' }}</x-admin.button>
                @unless ($title->is_published)
                    <x-admin.button variant="ghost" type="submit" name="intent" value="draft">Сохранить
                        черновик</x-admin.button>
                @endunless
                @if ($title->exists)
                    @if ($title->is_published)
                        <x-admin.button variant="ghost" type="submit" name="intent" value="unpublish">Снять с
                            публикации</x-admin.button>
                    @endif
                    <x-admin.button variant="danger" type="submit"
                        form="delete-title"><x-admin.icon name="delete" />Удалить произведение</x-admin.button>
                @endif
            </section>
            <section class="admin-panel admin-form-panel glass glass--card">
                <h2>Постер</h2>
                <div class="admin-image-preview admin-image-preview--poster js-image-preview" >
                    @if ($title->poster_path)
                        <img src="{{ asset('storage/' . $title->poster_path) }}"
                        alt="Постер {{ $title->title }}">@else<x-admin.icon name="titles" /><span>Постер не
                            выбран</span>
                    @endif
                </div>
                <x-admin.field label="{{ $title->poster_path ? 'Заменить постер' : 'Загрузить постер' }}" name="poster"
                    type="file" accept="image/jpeg,image/png,image/webp" class="js-image-input" />
                <p class="admin-muted">JPG, PNG или WebP. Пропорции 2:3.</p>
            </section>
            <section class="admin-panel admin-form-panel glass glass--card">
                <h2>Фоновое изображение</h2>
                <div class="admin-image-preview js-image-preview" >
                    @if ($title->backdrop_path)
                        <img src="{{ asset('storage/' . $title->backdrop_path) }}"
                        alt="Фоновое изображение">@else<x-admin.icon name="titles" /><span>Изображение не
                            выбрано</span>
                    @endif
                </div><x-admin.field label="Загрузить изображение" name="backdrop" type="file"
                    accept="image/jpeg,image/png,image/webp" class="js-image-input" />
            </section>
            <section class="admin-panel admin-form-panel glass glass--card">
                <h2>Трейлер</h2><x-admin.field label="Ссылка на трейлер" name="trailer_url" :value="$title->trailer_url"
                    type="url" placeholder="https://…" maxlength="2048" />
            </section>
        </aside>
    </form>
    @if ($title->exists)
        <form id="delete-title" action="{{ route('admin.titles.destroy', $title) }}" method="post"
            title="Удалить произведение вместе с сезонами, сериями и файлами?">@csrf @method('delete')</form>
    @endif
@endsection
