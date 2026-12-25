@extends('layouts.admin', ['pageTitle' => 'Сводка', 'pageLead' => 'Общая статистика сайта Specto'])
@section('actions')
    <x-admin.button href="{{ route('admin.titles.create') }}">
        <x-admin.icon name="plus" />Добавить произведение</x-admin.button>
@endsection
@section('content')
    <section class="admin-stats">
        @foreach ([['Произведений', $stats['titles'], 'Фильмы ' . $stats['movies'] . ' · Сериалы ' . $stats['series'], 'titles'], ['Пользователей', $stats['users'], 'Заблокировано: ' . $stats['blocked'], 'users'], ['Комментариев', $stats['reviews'], 'Скрытых: ' . $stats['hidden'], 'reviews'], ['Оценок', $stats['ratings'], 'Средняя оценка: ' . ($stats['average'] === null ? '–' : number_format($stats['average'], 1, ',', '')), 'tag']] as [$label, $value, $note, $icon])
            <article class="admin-panel admin-stat glass glass--card">
                <div class="admin-stat-top">{{ $label }}<x-admin.icon :name="$icon" /></div>
                <strong>{{ number_format($value, 0, ',', ' ') }}</strong>
                <p>{{ $note }}</p>
            </article>
        @endforeach
    </section>
    <div class="admin-dashboard-grid">
        <section class="admin-panel glass glass--card">
            <div class="admin-section-heading">
                <h2>Недавно добавленные произведения</h2><a class="admin-link" href="{{ route('admin.titles') }}">Все
                    произведения</a>
            </div>
            <div class="admin-recent-list">
                @forelse ($titles as $title)
                    <a class="admin-recent" href="{{ route('admin.titles.edit', $title) }}">
                        <div class="admin-thumb">
                            @if ($title->poster_path)
                            <img src="{{ asset('storage/' . $title->poster_path) }}" alt="">@else<x-admin.icon
                                    name="titles" />
                            @endif
                        </div>
                        <div class="admin-recent-title">
                            <strong>{{ $title->title }}</strong><span>{{ $title->isMovie() ? 'Фильм' : 'Сериал' }} ·
                                {{ $title->yearLabel() }}</span>
                        </div><x-admin.status :active="$title->is_published" /><time>{{ $title->created_at?->format('d.m.Y') }}</time>
                    </a>
                @empty<p class="admin-empty">Произведений пока нет.</p>
                @endforelse
            </div>
        </section>
        <section class="admin-panel glass glass--card">
            <h2>Последние комментарии</h2>
            <div class="admin-comment-feed">
                @forelse ($reviews as $review)
                    <article>
                        <div class="admin-section-heading">
                            <strong>{{ $review->user->username }}</strong><time>{{ $review->created_at?->format('d.m') }}</time>
                        </div>
                        <p>{{ Str::limit($review->body, 130) }}</p><span>{{ $review->title->title }}</span>
                </article>@empty<p class="admin-empty">Комментариев пока нет.</p>
                @endforelse
            </div><x-admin.button variant="ghost" href="{{ route('admin.reviews') }}">Перейти к модерации</x-admin.button>
        </section>
    </div>
@endsection
