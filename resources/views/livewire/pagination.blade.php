@if ($paginator->hasPages())
    <nav class="pagination">
        @foreach ($elements as $element)
            @if (is_string($element))
                <span>{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="is-active is-current" >{{ $page }}</span>
                    @else<button type="button" wire:key="{{ $paginator->getPageName() }}-{{ $page }}"
                            wire:click="gotoPage({{ $page }}, '{{ $paginator->getPageName() }}')"
                            wire:loading.attr="disabled">{{ $page }}</button>
                    @endif
                @endforeach
            @endif
        @endforeach
    </nav>
@endif
