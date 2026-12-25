@php
    $tabs = [
        [
            'href' => route('account.continue'),
            'label' => 'Незавершенные',
            'active' => request()->routeIs('account.continue'),
        ],
        [
            'href' => route('account.reviews'),
            'label' => 'Отзывы',
            'active' => request()->routeIs('account.reviews', 'account.reviews.edit'),
        ],
        ['href' => route('account.ratings'), 'label' => 'Оценки', 'active' => request()->routeIs('account.ratings')],
        [
            'href' => route('account.favorites'),
            'label' => 'Избранное',
            'active' => request()->routeIs('account.favorites'),
        ],
    ];
@endphp

<nav class="cab-tabs glass glass--card">
    @foreach ($tabs as $tab)
        <a href="{{ $tab['href'] }}" @class(['cab-tab', 'btn btn-primary' => $tab['active'], 'is-current' => $tab['active']])
            >
            @if ($tab['active'])
                <span class="btn-glow"></span>
                <span class="btn-disc"></span>
                <span class="btn-fill"></span>
                <span class="btn-label">{{ $tab['label'] }}</span>
            @else
                {{ $tab['label'] }}
            @endif
        </a>
    @endforeach
</nav>
