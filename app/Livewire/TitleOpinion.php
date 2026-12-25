<?php

namespace App\Livewire;

use App\Models\Title;
use App\Services\AccountActions;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class TitleOpinion extends Component
{
    use WithPagination;

    #[Locked]
    public int $titleId;

    public $score = null;

    public string $body = '';

    public string $status = '';

    #[Locked]
    public bool $editingReview = false;

    public function mount(int $titleId): void
    {
        $this->titleId = $titleId;
        if ($user = auth()->user()) {
            $this->score = $user->ratings()->where('title_id', $titleId)->value('score');
            $this->body = $user->reviews()->where('title_id', $titleId)->value('body') ?? '';
        }
    }

    public function saveRating(): void
    {
        app(AccountActions::class)->user();
        $data = $this->validate([
            'score' => ['required', 'integer', 'between:1,10'],
        ]);
        app(AccountActions::class)->opinion(Title::findOrFail($this->titleId), $data);
        $this->status = 'Оценка сохранена.';
        $this->dispatch('opinion-updated');
        $this->dispatch('account-updated');
    }

    public function saveReview(): void
    {
        app(AccountActions::class)->user();
        $this->body = trim($this->body);
        $data = $this->validate([
            'body' => ['required', 'string', 'min:10', 'max:2000'],
        ]);
        app(AccountActions::class)->opinion(Title::findOrFail($this->titleId), $data);
        $this->editingReview = false;
        $this->status = 'Комментарий сохранён.';
        $this->resetPage('reviewsPage');
        $this->dispatch('opinion-updated');
        $this->dispatch('account-updated');
    }

    public function editReview(): void
    {
        $review = app(AccountActions::class)->user()->reviews()->where('title_id', $this->titleId)->firstOrFail();
        $this->body = $review->body;
        $this->editingReview = true;
        $this->resetValidation('body');
    }

    public function cancelReview(): void
    {
        $this->editingReview = false;
        $this->resetValidation('body');
    }

    public function deleteReview(): void
    {
        Title::published()->findOrFail($this->titleId);
        app(AccountActions::class)->user()->reviews()->where('title_id', $this->titleId)->firstOrFail()->delete();
        $this->body = '';
        $this->editingReview = false;
        $this->resetValidation('body');
        $this->status = 'Комментарий удалён.';
        $this->resetPage('reviewsPage');
        $this->dispatch('opinion-updated');
        $this->dispatch('account-updated');
    }

    public function clearRating(): void
    {
        app(AccountActions::class)->user()->ratings()->where('title_id', $this->titleId)->delete();
        $this->score = null;
        $this->resetValidation('score');
        $this->status = 'Оценка удалена.';
        $this->dispatch('opinion-updated');
    }

    public function render()
    {
        $title = Title::findOrFail($this->titleId);
        abort_unless($title->is_published, 404);

        $reviews = $title->reviews()->where('is_visible', true)->with('user')->latest()->orderByDesc('id')->paginate(10, ['*'], 'reviewsPage');
        $userIds = $reviews->getCollection()->pluck('user_id')->push(auth()->id())->filter()->unique();

        return view('livewire.title-opinion', [
            'title' => $title,
            'reviews' => $reviews,
            'reviewScores' => $title->ratings()->whereIn('user_id', $userIds)->pluck('score', 'user_id'),
            'ownReview' => auth()->user()?->reviews()->where('title_id', $title->id)->first(),
        ]);
    }
}
