@extends('layouts.admin', ['pageTitle' => 'Произведения', 'pageLead' => 'Каталог фильмов и сериалов'])
@section('actions')
    <x-admin.button href="{{ route('admin.titles.create') }}">
        <x-admin.icon name="plus" />Добавить произведение</x-admin.button>
@endsection
@section('content')
    <form class="admin-panel admin-filters glass glass--card" action="{{ route('admin.titles') }}" method="get">
        <x-admin.field label="Поиск по названию" name="q" :value="request('q')" type="search"
            placeholder="Название или оригинальное название" />
        <label class="field"><span class="field-label">Тип</span><select class="field-input" name="type">
                <option value="">Все типы</option>
                @foreach (['movie' => 'Фильм', 'series' => 'Сериал'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('type') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label class="field"><span class="field-label">Статус</span><select class="field-input" name="status">
                <option value="">Любой статус</option>
                <option value="published" @selected(request('status') === 'published')>Опубликовано</option>
                <option value="draft" @selected(request('status') === 'draft')>Черновик</option>
            </select></label>
        <label class="field"><span class="field-label">Жанр</span><select class="field-input" name="genre">
                <option value="">Все жанры</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->slug }}" @selected(request('genre') === $genre->slug)>{{ $genre->name }}</option>
                @endforeach
            </select>
        </label>
        <x-admin.button type="submit">Найти</x-admin.button><a class="admin-link"
            href="{{ route('admin.titles') }}">Сбросить</a>
    </form>
    <section class="admin-panel admin-table-panel glass glass--card">
        <div class="admin-table-scroll" tabindex="0">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Тип</th>
                        <th>Год</th>
                        <th>Жанры</th>
                        <th>Статус</th>
                        <th>Обновлено</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($titles as $title)
                        <tr>
                            <td><a class="admin-title-cell" href="{{ route('admin.titles.edit', $title) }}"><span
                                        class="admin-thumb">
                                        @if ($title->poster_path)
                                            <img src="{{ asset('storage/' . $title->poster_path) }}"
                                            alt="">@else<x-admin.icon name="titles" />
                                        @endif
                                    </span><span><strong>{{ $title->title }}</strong><small>{{ $title->original_title }}</small></span></a>
                            </td>
                            <td>{{ $title->isMovie() ? 'Фильм' : 'Сериал' }}</td>
                            <td>{{ $title->yearLabel() }}</td>
                            <td>{{ $title->genres->pluck('name')->join(', ') ?: '–' }}</td>
                            <td><x-admin.status :active="$title->is_published" /></td>
                            <td>{{ $title->updated_at?->format('d.m.Y') }}</td>
                            <td>
                                <div class="admin-row-actions"><a class="icon-btn icon-btn--glyph admin-icon-button"
                                        href="{{ route('admin.titles.edit', $title) }}"><x-admin.icon name="edit" /></a>
                                    <form method="post" action="{{ route('admin.titles.publication', $title) }}">@csrf
                                        @method('patch')<input type="hidden" name="is_published"
                                            value="{{ $title->is_published ? 0 : 1 }}"><button
                                            class="icon-btn icon-btn--glyph admin-icon-button" type="submit"><x-admin.icon
                                                name="eye" /></button></form>
                                    <form method="post" action="{{ route('admin.titles.destroy', $title) }}"
                                        title="Удалить произведение вместе с сезонами, сериями и файлами?">@csrf
                                        @method('delete')<button
                                            class="icon-btn icon-btn--glyph admin-icon-button admin-danger" type="submit"><x-admin.icon
                                                name="delete" /></button></form>
                                </div>
                            </td>
                        </tr>
                    @empty<tr>
                            <td colspan="7" class="admin-empty">Произведения не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>{{ $titles->links() }}
@endsection
