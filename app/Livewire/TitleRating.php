<?php

namespace App\Livewire;

use App\Models\Title;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class TitleRating extends Component
{
    #[Locked]
    public int $titleId;

    #[On('opinion-updated')]
    public function refreshRating(): void {}

    public function render()
    {
        $title = Title::published()->withAvg('ratings', 'score')->findOrFail($this->titleId);

        return view('livewire.title-rating', compact('title'));
    }
}
