<div class="watch-list account-reviews-list">
    @forelse($rows as $review)
        @php($title = $review->title)
        <article class="watch account-media-card account-review-card glass glass--card"
            wire:key="review-{{ $review->id }}">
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
                    <li class="tag tag--rate">Средняя: {{ $title->ratingLabel() }}</li>
                    <li class="tag">{{ $title->yearLabel() }}</li>
                    @if ($title->countries->isNotEmpty())
                        <li class="tag">{{ $title->countries->pluck('name')->join(', ') }}</li>
                    @endif
                </ul>
                <p class="account-review-text">{{ $review->body }}</p>
                <div class="account-review-meta">
                    @unless ($review->is_visible)
                        <span class="hidden-mark">Скрыт модератором</span>
                    @endunless
                    @php($reviewDate = $review->wasEdited() ? $review->updated_at : $review->created_at)
                    <span>{{ $review->wasEdited() ? 'Изменён' : 'Опубликован' }} <time
                            datetime="{{ $reviewDate->toIso8601String() }}">{{ $reviewDate->format('d.m.Y') }}</time></span>
                </div>
                <div class="account-form-actions"><x-primary-button type="button"
                        wire:click="editReview({{ $review->id }})" :disabled="$editingReviewId === $review->id"
                        wire:loading.attr="disabled">Редактировать</x-primary-button><x-primary-button variant="ghost"
                        type="button" wire:click="removeReview({{ $review->id }})"
                        wire:confirm="Удалить этот комментарий?" wire:loading.attr="disabled">Удалить
                        отзыв</x-primary-button></div>
            </div>
            @if ($editingReviewId === $review->id)
                <form class="account-review-edit" id="review-editor-{{ $review->id }}" wire:submit="saveReview">
                    @unless ($review->is_visible)
                        <p class="field-hint">Комментарий скрыт модератором. Изменение текста не меняет его видимость.</p>
                    @endunless
                    <label class="field-label" for="review-body-{{ $review->id }}">Текст отзыва</label>
                    <textarea class="field-input account-review-input" id="review-body-{{ $review->id }}" wire:model="body" required
                        minlength="10" maxlength="2000" rows="5"></textarea>
                    @error('body')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    <div class="account-form-actions"><x-primary-button type="submit"
                            wire:loading.attr="disabled">Сохранить</x-primary-button><x-primary-button variant="ghost"
                            type="button" wire:click="cancelEdit"
                            wire:loading.attr="disabled">Отмена</x-primary-button></div>
                </form>
            @endif
        </article>
    @empty
        <p class="empty-state">Комментариев пока нет{{ $filter ? ' для выбранного типа' : '' }}.</p>
    @endforelse
</div>
