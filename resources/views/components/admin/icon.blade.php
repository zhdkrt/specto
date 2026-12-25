@props(['name'])
<svg {{ $attributes->merge(['class' => 'admin-icon']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor"
    stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
    @switch($name)
        @case('dashboard')
            <path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z" />
        @break

        @case('titles')
            <rect x="3" y="3" width="18" height="18" rx="3" />
            <path d="M3 8h18M3 16h18M8 3v18M16 3v18" />
        @break

        @case('tag')
            <path d="M3 12l9-9h9v9l-9 9z" />
            <circle cx="16.5" cy="7.5" r="1" />
        @break

        @case('reviews')
            <path d="M4 4h16v12H9l-5 4z" />
        @break

        @case('users')
            <circle cx="9" cy="8" r="4" />
            <path d="M2 21v-2a7 7 0 0114 0v2M17 4a4 4 0 010 8M22 21v-2a7 7 0 00-4-6" />
        @break

        @case('edit')
            <path d="M14 5l5 5M4 20l5-1L21 7l-5-5L4 14z" />
        @break

        @case('eye')
            <path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z" />
            <circle cx="12" cy="12" r="3" />
        @break

        @case('delete')
            <path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7M14 10v7" />
        @break

        @case('plus')
            <path d="M12 4v16M4 12h16" />
        @break

        @case('back')
            <path d="M20 12H4M10 6l-6 6 6 6" />
        @break

        @case('logout')
            <path d="M9 4H3v16h6M14 7l5 5-5 5M8 12h13" />
        @break

        @case('video')
            <rect x="2" y="5" width="14" height="14" rx="3" />
            <path d="M16 10l6-4v12l-6-4" />
        @break

        @default
            <path d="M5 12h14" />
    @endswitch
</svg>
