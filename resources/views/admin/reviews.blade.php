@extends('layouts.admin', ['pageTitle' => 'Комментарии', 'pageLead' => 'Модерация комментариев к произведениям'])
@section('content')
    <form class="admin-panel admin-filters glass glass--card" action="{{ route('admin.reviews') }}" method="get">
        <x-admin.field label="Поиск по тексту или автору" name="q" :value="request('q')" type="search"
            placeholder="Текст или логин" /><label class="field"><span class="field-label">Произведение</span><select
                class="field-input" name="title">
                <option value="">Все произведения</option>
                @foreach ($titles as $title)
                    <option value="{{ $title->id }}" @selected(request('title') == $title->id)>{{ $title->title }}</option>
                @endforeach
            </select>
        </label><label class="field"><span class="field-label">Видимость</span><select class="field-input" name="status">
                <option value="">Все комментарии</option>
                <option value="visible" @selected(request('status') === 'visible')>Видимые</option>
                <option value="hidden" @selected(request('status') === 'hidden')>Скрытые</option>
            </select></label><x-admin.button type="submit">Найти</x-admin.button><a class="admin-link"
            href="{{ route('admin.reviews') }}">Сбросить</a>
    </form>
    <section class="admin-panel admin-table-panel glass glass--card">
        <div class="admin-table-scroll" tabindex="0">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Автор</th>
                        <th>Комментарий</th>
                        <th>Произведение</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reviews as $review)
                        <tr>
                            <td><strong>{{ $review->user->username }}</strong></td>
                            <td class="admin-review-body">{{ $review->body }}</td>
                            <td><a href="{{ route('admin.titles.edit', $review->title) }}">{{ $review->title->title }}</a>
                            </td>
                            <td>{{ $review->created_at?->format('d.m.Y') }}</td>
                            <td><x-admin.status :active="$review->is_visible" yes="Виден" no="Скрыт" /></td>
                            <td>
                                <div class="admin-row-actions">
                                    <form method="post" action="{{ route('admin.reviews.save', $review) }}">@csrf
                                        @method('patch')<input type="hidden" name="is_visible"
                                            value="{{ $review->is_visible ? 0 : 1 }}"><x-admin.button variant="ghost"
                                            class="admin-button--small"
                                            type="submit">{{ $review->is_visible ? 'Скрыть' : 'Вернуть' }}</x-admin.button>
                                    </form>
                                    <form method="post" action="{{ route('admin.reviews.save', $review) }}"
                                        title="Удалить комментарий?">@csrf @method('delete')<button
                                            class="icon-btn icon-btn--glyph admin-icon-button admin-danger" type="submit"><x-admin.icon name="delete" /></button></form>
                                </div>
                            </td>
                    </tr>@empty<tr>
                            <td colspan="6" class="admin-empty">Комментарии не найдены.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>{{ $reviews->links() }}
@endsection
