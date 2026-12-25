<?php

namespace App\Livewire;

use App\Models\Title;
use App\Services\AccountActions;
use App\Services\ContinueWatching;
use App\Services\TitleInteractions;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class AccountLists extends Component
{
    use WithPagination;

    #[Locked]
    public string $section;

    #[Url(except: '')]
    public string $filter = '';

    public array $scores = [];

    #[Locked]
    public ?int $editingReviewId = null;

    public string $body = '';

    public string $status = '';

    public function mount(string $section, ?int $initialReviewId = null): void
    {
        abort_unless(in_array($section, ['continue', 'favorites', 'ratings', 'reviews'], true), 404);
        app(AccountActions::class)->user();
        $this->section = $section;
        if ($initialReviewId !== null && $section === 'reviews') {
            $this->editReview($initialReviewId);
            $review = app(AccountActions::class)->review($initialReviewId);
            $newer = app(AccountActions::class)->user()->reviews()
                ->where(function ($query) use ($review) {
                    $query->where('created_at', '>', $review->created_at)
                        ->orWhere(fn ($sameDate) => $sameDate->where('created_at', $review->created_at)->where('id', '>', $review->id));
                })->count();
            $this->setPage(intdiv($newer, 12) + 1);
        }
    }

    public function updatedFilter(): void
    {
        $this->validate(['filter' => ['string', Rule::in(['', Title::MOVIE, Title::SERIES])]]);
        $this->resetPage();
    }

    private function changed(string $message, bool $resetPage = true): void
    {
        $this->status = $message;
        if ($resetPage) {
            $this->resetPage();
        }
        $this->dispatch('account-updated');
    }

    private function removed(string $message): void
    {
        $this->changed($message, false);
    }

    public function removeFavorite(int $titleId): void
    {
        app(AccountActions::class)->user()->favorites()->where('title_id', $titleId)->delete();
        app(TitleInteractions::class)->forget($titleId);
        $this->removed('Произведение удалено из избранного.');
    }

    public function removeProgress(int $titleId): void
    {
        app(AccountActions::class)->forgetProgress(Title::findOrFail($titleId));
        $this->removed('Произведение удалено из списка просмотра.');
    }

    public function saveRating(int $titleId): void
    {
        $rating = app(AccountActions::class)->user()->ratings()->where('title_id', $titleId)->firstOrFail();
        $data = $this->validate(['scores.'.$titleId => ['required', 'integer', 'between:1,10']], [], ['scores.'.$titleId => 'оценка']);
        $score = (int) $data['scores'][$titleId];
        $this->scores[$titleId] = $score;
        if ((int) $rating->score === $score) {
            return;
        }
        $rating->update(['score' => $score]);
        $this->changed('Оценка сохранена.');
    }

    public function removeRating(int $titleId): void
    {
        app(AccountActions::class)->user()->ratings()->where('title_id', $titleId)->delete();
        unset($this->scores[$titleId]);
        $this->removed('Оценка удалена.');
    }

    public function editReview(int $id): void
    {
        $review = app(AccountActions::class)->review($id);
        $this->editingReviewId = $review->id;
        $this->body = $review->body;
        $this->resetValidation();
    }

    public function cancelEdit(): void
    {
        $this->editingReviewId = null;
        $this->body = '';
        $this->resetValidation();
    }

    public function saveReview(): void
    {
        $review = app(AccountActions::class)->review($this->editingReviewId ?? 0);
        $this->body = trim($this->body);
        $this->validate(['body' => ['required', 'string', 'min:10', 'max:2000']]);
        $review->update(['body' => $this->body]);
        $this->cancelEdit();
        $this->changed('Комментарий сохранён.', false);
    }

    public function removeReview(int $id): void
    {
        app(AccountActions::class)->review($id)->delete();
        if ($this->editingReviewId === $id) {
            $this->cancelEdit();
        }
        $this->removed('Комментарий удалён.');
    }

    public function render()
    {
        $user = app(AccountActions::class)->user();
        $type = in_array($this->filter, [Title::MOVIE, Title::SERIES], true) ? $this->filter : null;
        if ($this->section === 'continue') {
            $rows = app(ContinueWatching::class)->paginate($user, $type, $this->getPage());
        } elseif ($this->section === 'favorites') {
            $rows = $user->favoriteTitles()->with(['genres', 'countries', 'video'])->withAvg('ratings', 'score')
                ->when($type, fn ($q) => $q->where('type', $type))->orderByPivot('created_at', 'desc')->orderByDesc('titles.id')->paginate(12);
        } else {
            $query = $this->section === 'ratings' ? $user->ratings() : $user->reviews();
            $rows = $query->with(['title' => fn ($q) => $q->with('countries')->withAvg('ratings', 'score')])
                ->when($type, fn ($q) => $q->whereHas('title', fn ($q) => $q->where('type', $type)))
                ->latest($this->section === 'reviews' ? 'created_at' : 'updated_at')->orderByDesc('id')->paginate(12);
            if ($this->section === 'ratings') {
                foreach ($rows as $rating) {
                    $this->scores[$rating->title_id] ??= $rating->score;
                }
            }
        }

        if ($this->getPage() > max(1, $rows->lastPage())) {
            $this->setPage(max(1, $rows->lastPage()));

            return $this->render();
        }

        if ($this->section === 'favorites') {
            app(TitleInteractions::class)->prime($rows->getCollection());
        }

        return view('livewire.account-lists', compact('rows'));
    }
}
