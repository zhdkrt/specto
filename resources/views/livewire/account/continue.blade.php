<div class="watch-list account-continue-list">
    @forelse ($rows as $item)
        <article class="watch glass glass--card" wire:key="progress-{{ $item->title->id }}">
            <a href="{{ route('titles.watch', ['title' => $item->title, 'episode' => $item->episode?->id]) }}"
                class="watch-poster">
                @if ($item->title->poster_path)
                    <img src="{{ asset('storage/' . $item->title->poster_path) }}" alt="{{ $item->title->title }}">
                @else
                    <span class="poster-fallback">{{ mb_substr($item->title->title, 0, 1) }}</span>
                @endif
            </a>
            <div class="watch-body">
                <h2 class="watch-title"><a
                        href="{{ route('titles.watch', ['title' => $item->title, 'episode' => $item->episode?->id]) }}">{{ $item->title->title }}</a>
                </h2>
                <ul class="watch-tags">
                    <li class="tag tag--rate">
                        {{ $item->title->hasRating() ? number_format((float) $item->title->ratings_avg_score, 1, ',', '') : '–' }}
                    </li>
                    @if ($item->durationSeconds)
                        <li class="tag">{{ \App\Support\Duration::label($item->durationSeconds) }}</li>
                    @endif
                    @if ($item->title->countries->first())
                        <li class="tag">{{ $item->title->countries->first()->name }}</li>
                    @endif
                    <li class="tag">{{ $item->title->yearLabel() }}</li>
                </ul>
                @if ($item->placeLabel())
                    <p class="watch-desc">{{ $item->placeLabel() }}{{ $item->startsNext ? ' · следующая серия' : '' }}
                    </p>
                @else
                    <p class="watch-desc">{{ \Illuminate\Support\Str::limit($item->title->description, 180) }}</p>
                @endif
                <div class="progress" role="progressbar">
                    <div class="progress-fill" style="width: {{ $item->percent() }}%"></div>
                    <span class="progress-label">{{ \App\Support\Duration::precise($item->positionSeconds) }}</span>
                </div>
                <div class="watch-actions">
                    <a href="{{ route('titles.watch', ['title' => $item->title, 'episode' => $item->episode?->id]) }}"
                        class="icon-btn icon-btn--glyph"><img class="icon-play"
                            src="{{ asset('assets/icons/play-fill.svg') }}" alt=""></a>
                    <button type="button" class="icon-btn icon-btn--glyph"
                        wire:click="removeProgress({{ $item->title->id }})" wire:loading.attr="disabled"><img src="{{ asset('assets/icons/close.svg') }}"
                            alt=""></button>
                </div>
            </div>
        </article>
    @empty
        <p class="empty-state">Нет незавершённых просмотров.</p>
    @endforelse
</div>
