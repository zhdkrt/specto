@if ($rows->isEmpty())
    <p class="empty-state">В избранном пока пусто{{ $filter ? ' для выбранного типа' : '' }}. <a class="text-link"
            href="{{ route('catalog') }}">Перейти в каталог</a></p>
@else
    <div class="movie-row">
        @foreach ($rows as $title)
            @if ($title->is_published)
                <x-poster :title="$title" :show-favorite="false" wire:key="favorite-{{ $title->id }}">
                    <x-slot:favorite>
                        <button class="poster-fav" type="button" wire:click="removeFavorite({{ $title->id }})"
                            wire:loading.attr="disabled"><img
                                src="{{ asset('assets/icons/heart-fill.svg') }}" alt=""></button>
                    </x-slot:favorite>
                </x-poster>
            @else
                <div class="poster unavailable-poster" wire:key="favorite-{{ $title->id }}">
                    <span>{{ $title->title }}</span><small>Произведение недоступно</small><button class="poster-fav"
                        type="button" wire:click="removeFavorite({{ $title->id }})" wire:loading.attr="disabled"><img
                            src="{{ asset('assets/icons/heart-fill.svg') }}" alt=""></button>
                </div>
            @endif
        @endforeach
    </div>
@endif
