@props(['title', 'badge' => false, 'light' => false, 'showFavorite' => true])

<div {{ $attributes->class(['poster']) }}>
    <a href="{{ route('titles.show', $title) }}" class="poster-link">
        @if ($title->poster_path)
            <img src="{{ asset('storage/' . $title->poster_path) }}" alt="{{ $title->title }}">
        @else
            <span class="poster-fallback">{{ mb_substr($title->title, 0, 1) }}</span>
        @endif
        @if ($badge)
            <span @class(['badge', 'badge-new', 'badge-new--light' => $light])>Новинка</span>
        @endif
        @if ($title->hasRating())
            <span @class([
                'badge',
                'badge-rating',
                'badge-rating--' . $title->ratingTone(),
            ])>{{ $title->ratingLabel() }}</span>
        @endif
    </a>
    <span class="poster-hover">
        <span class="poster-shade"></span>
        <span class="poster-copy">
            <span class="poster-year">{{ $title->yearLabel() }}</span>
            <span class="poster-name">{{ $title->title }}</span>
            <span class="poster-desc">{{ \Illuminate\Support\Str::limit($title->description, 140) }}</span>
        </span>
        <a class="poster-play" href="{{ route('titles.watch', $title) }}"><img src="{{ asset('assets/icons/play-fill.svg') }}"
                alt=""></a>
    </span>
    @if (isset($favorite))
        {{ $favorite }}
    @elseif($showFavorite)
        <livewire:favorite-button :title-id="$title->id" variant="poster" />
    @endif
</div>
