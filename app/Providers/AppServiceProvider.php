<?php

namespace App\Providers;

use App\Http\Middleware\EnsureNotBlocked;
use App\Services\ContinueWatching;
use App\Services\TitleInteractions;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(TitleInteractions::class);
        $this->app->scoped(ContinueWatching::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::defaultView('partials.pagination');

        Livewire::addPersistentMiddleware([EnsureNotBlocked::class]);
    }
}
