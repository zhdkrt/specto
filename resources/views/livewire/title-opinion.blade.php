<section>
    <h2 class="film-block-title reviews-title">Отзывы</h2>
    @if ($status)
        <p class="form-status" role="status">{{ $status }}</p>
    @endif
    <div class="reviews">
        <div class="review-list">
            @forelse($reviews as $review)
                <article class="review glass glass--card" wire:key="public-review-{{ $review->id }}">
                    <img class="review-avatar" src="{{ $review->user->avatarUrl() }}" alt="">
                    <div class="review-head">
                        <h3 class="review-name">{{ $review->user->displayName() }}</h3>
                        @if ($reviewScores->has($review->user_id))
                            <span class="review-score"><img src="{{ asset('assets/icons/star.svg') }}"
                                    alt=""><span>{{ number_format($reviewScores[$review->user_id], 1, ',', '') }}</span></span>
                        @endif
                    </div>
                    <p class="review-text account-review-text">{{ $review->body }}</p>
                    @php($reviewDate = $review->wasEdited() ? $review->updated_at : $review->created_at)
                    <div class="review-foot"><span>{{ $review->wasEdited() ? 'Изменён' : '' }}</span><time
                            class="review-date"
                            datetime="{{ $reviewDate->toIso8601String() }}">{{ $reviewDate->format('d.m.Y') }}</time>
                    </div>
                </article>
            @empty<p class="empty-state">Комментариев пока нет.</p>
            @endforelse
            {{ $reviews->links('livewire.pagination') }}
        </div>
        @auth
            <div class="review-form glass glass--card opinion-form">
                <h3>Поделитесь своим мнением</h3>
                <form class="opinion-rating-form" wire:submit="saveRating">
                    <div class="rate" role="radiogroup"><span class="rate-label">Ваша оценка</span>
                        <div class="rate-stars">
                            @foreach (range(10, 1) as $value)
                                <input type="radio" wire:model="score"
                                    id="opinion-score-{{ $titleId }}-{{ $value }}"
                                    value="{{ $value }}"><label class="rate-star"
                                    for="opinion-score-{{ $titleId }}-{{ $value }}" title="{{ $value }} из 10"><img
                                        src="{{ asset($value === 1 ? 'assets/icons/rate-star-first.svg' : 'assets/icons/rate-star.svg') }}"
                                        alt=""></label>
                            @endforeach
                        </div>
                    </div>
                    @error('score')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                    <div class="opinion-actions">
                        <x-primary-button wire:loading.attr="disabled">Сохранить оценку</x-primary-button>
                        @if ($reviewScores->has(auth()->id()))
                            <button class="text-link" type="button" wire:click="clearRating"
                                wire:loading.attr="disabled">Снять оценку</button>
                        @endif
                    </div>
                </form>
                @if ($ownReview && !$ownReview->is_visible)
                    <p class="field-hint">Ваш комментарий скрыт модератором. Изменение текста не меняет его видимость.</p>
                @endif
                @if (!$ownReview || $editingReview)
                    <form class="opinion-comment-form" wire:submit="saveReview">
                        <label class="field-label" for="opinion-body-{{ $titleId }}">Ваш комментарий</label>
                        <textarea class="review-input" id="opinion-body-{{ $titleId }}" wire:model="body"
                            placeholder="Поделитесь своим мнением…" required minlength="10" maxlength="2000"></textarea>
                        @error('body')
                            <span class="field-error">{{ $message }}</span>
                        @enderror
                        <div class="opinion-actions">
                            <x-primary-button wire:loading.attr="disabled">{{ $ownReview ? 'Сохранить изменения' : 'Опубликовать' }}</x-primary-button>
                            @if ($ownReview)
                                <button class="text-link" type="button" wire:click="cancelReview"
                                    wire:loading.attr="disabled">Отмена</button>
                                <button class="text-link" type="button" wire:click="deleteReview"
                                    wire:confirm="Удалить Ваш комментарий? Оценка сохранится."
                                    wire:loading.attr="disabled">Удалить комментарий</button>
                            @endif
                        </div>
                    </form>
                @else
                    <div class="opinion-review-summary">
                        <p class="field-hint">{{ $ownReview->is_visible ? 'Ваш комментарий опубликован.' : 'Ваш комментарий сохранён.' }}</p>
                        <button class="text-link" type="button" wire:click="editReview"
                            wire:loading.attr="disabled">Редактировать комментарий</button>
                    </div>
                @endif
            </div>
        @else
            <div class="review-form glass glass--card opinion-form">
                <h3>Поделитесь своим мнением</h3>
                <p class="field-hint">Войдите, чтобы оценить произведение и оставить комментарий.</p><x-primary-button
                    :href="route('login', ['redirect' => route('titles.show', $title)])">Войти</x-primary-button>
            </div>
        @endauth
    </div>
</section>
