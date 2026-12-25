@props(['name'])
<svg {{ $attributes }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
    stroke-linejoin="round">
    @switch($name)
        @case('play')
            <path d="m9 5 11 7-11 7z" fill="currentColor" stroke="none" />
        @break

        @case('pause')
            <path d="M8 5v14M16 5v14" stroke-width="4" />
        @break

        @case('volume')
            <path d="m11 4-6 5H2v6h3l6 5zM15 8a6 6 0 0 1 0 8M18 4a11 11 0 0 1 0 16" />
        @break

        @case('muted')
            <path d="m11 4-6 5H2v6h3l6 5zM16 9l6 6M22 9l-6 6" />
        @break

        @case('fullscreen')
            <path d="M8 3H3v5M16 3h5v5M21 16v5h-5M8 21H3v-5" />
        @break

        @case('exit-fullscreen')
            <path d="M3 8h5V3M16 3v5h5M21 16h-5v5M8 21v-5H3" />
        @break

        @case('backward')
            <path d="M4 8a9 9 0 1 1-1 7M4 3v5h5" /><text x="8" y="16" fill="currentColor" stroke="none" font-size="8"
                font-family="sans-serif">10</text>
        @break

        @case('forward')
            <path d="M20 8a9 9 0 1 0 1 7M20 3v5h-5" /><text x="8" y="16" fill="currentColor" stroke="none" font-size="8"
                font-family="sans-serif">10</text>
        @break

        @case('next')
            <path d="m5 5 10 7-10 7z" fill="currentColor" stroke="none" />
            <path d="M19 5v14" />
        @break

        @case('previous')
            <path d="m19 5-10 7 10 7z" fill="currentColor" stroke="none" />
            <path d="M5 5v14" />
        @break
    @endswitch
</svg>
