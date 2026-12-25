<?php

namespace App\Livewire;

use App\Models\Title;
use App\Services\AccountActions;
use App\Services\TitleInteractions;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class FavoriteButton extends Component
{
    #[Locked]
    public int $titleId;

    #[Locked]
    public string $variant = 'default';

    #[On('favorite-updated.{titleId}')]
    public function refreshFavorite(): void {}

    public function toggle(): void
    {
        app(AccountActions::class)->favorite(Title::findOrFail($this->titleId));
        $this->dispatch('account-updated');
        $this->dispatch('favorite-updated.'.$this->titleId);
    }

    public function render()
    {
        $interactions = app(TitleInteractions::class);
        $title = $interactions->title($this->titleId);
        abort_unless($title->is_published, 404);

        return view('livewire.favorite-button', [
            'title' => $title,
            'saved' => $interactions->saved($title->id),
        ]);
    }
}
