<div class="watch-list ratings-list">
    @forelse($rows as $rating)
        @php($title = $rating->title)
        <article class="watch rating-card account-media-card glass glass--card" wire:key="rating-{{ $rating->id }}">
            @if ($title->is_published)
                <a class="watch-poster" href="{{ route('titles.show', $title) }}">@else<span class="watch-poster">
            @endif
            @if ($title->poster_path)
            <img src="{{ asset('storage/' . $title->poster_path) }}" alt="{{ $title->title }}">@else<span
                    class="poster-fallback">{{ mb_substr($title->title, 0, 1) }}</span>
            @endif
            @if ($title->is_published)
            </a>@else</span>
            @endif
            <div class="watch-body">
                <h2 class="watch-title">
                    @if ($title->is_published)
                        <a href="{{ route('titles.show', $title) }}">{{ $title->title }}</a>@else{{ $title->title }}
                        <small class="field-hint">Недоступно</small>
                    @endif
                </h2>
                <ul class="watch-tags">
                    <li class="tag tag--rate">Ваша: {{ $rating->score }}/10</li>
                    <li class="tag">Средняя: {{ $title->ratingLabel() }}</li>
                    <li class="tag">{{ $title->yearLabel() }}</li>
                    @if ($title->countries->isNotEmpty())
                        <li class="tag">{{ $title->countries->pluck('name')->join(', ') }}</li>
                    @endif
                </ul>
                <p class="watch-desc">{{ \Illuminate\Support\Str::limit($title->description, 180) }}</p>
                <form class="rating-actions" wire:submit="saveRating({{ $rating->title_id }})">
                    <label class="rating-score-field"><span class="filter-label">Новая оценка</span><span
                            class="select select--compact"><select
                                wire:model.live.number="scores.{{ $rating->title_id }}">
                                @foreach (range(1, 10) as $score)
                                    <option value="{{ $score }}">{{ $score }}</option>
                                @endforeach
                            </select><img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}"
                                alt=""></span></label>
                    <x-primary-button type="submit" :disabled="(int) ($scores[$rating->title_id] ?? $rating->score) === (int) $rating->score"
                        wire:loading.attr="disabled">Сохранить</x-primary-button>
                    <x-primary-button variant="ghost" type="button" wire:click="removeRating({{ $rating->title_id }})"
                        wire:loading.attr="disabled">Снять оценку</x-primary-button>
                </form>
                @error('scores.' . $rating->title_id)
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </article>
    @empty
        <p class="empty-state">Оценок пока нет{{ $filter ? ' для выбранного типа' : '' }}.</p>
    @endforelse
</div>
