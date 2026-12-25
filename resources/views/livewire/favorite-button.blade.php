<div @class([
    'favorite-control',
    'favorite-control--poster' => $variant === 'poster',
])>
    @auth
        <button type="button" wire:click="toggle" wire:loading.attr="disabled" @class([
            'poster-fav' => $variant === 'poster',
            'icon-btn' => $variant !== 'poster',
            'icon-btn--on' => $saved && $variant !== 'poster',
        ])><img
                src="{{ asset($saved ? 'assets/icons/heart-fill.svg' : ($variant === 'poster' ? 'assets/icons/heart-outline.svg' : 'assets/icons/heart.svg')) }}"
                alt=""></button>
    @else
        <a @class([
            'poster-fav' => $variant === 'poster',
            'icon-btn' => $variant !== 'poster',
        ]) href="{{ route('login', ['redirect' => route('titles.show', $title)]) }}"><img
                src="{{ asset($variant === 'poster' ? 'assets/icons/heart-outline.svg' : 'assets/icons/heart.svg') }}"
                alt=""></a>
    @endauth
</div>
