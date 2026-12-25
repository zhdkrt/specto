<?php

namespace App\Livewire;

use App\Services\AccountActions;
use App\Services\ContinueWatching;
use Livewire\Attributes\On;
use Livewire\Component;

class AccountSummary extends Component
{
    #[On('account-updated')]
    public function refreshSummary(): void {}

    public function render()
    {
        $user = app(AccountActions::class)->user();

        return view('account.partials.summary', [
            'continueCount' => app(ContinueWatching::class)->count($user),
            'favoritesCount' => $user->favorites()->count(),
            'reviewsCount' => $user->reviews()->count(),
        ]);
    }
}
