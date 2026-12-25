<section class="cab-top">
    <div class="profile-card glass glass--card">
        <img class="profile-avatar" src="{{ auth()->user()->avatarUrl() }}" alt="">
        <h1 class="profile-name">{{ auth()->user()->displayName() }}</h1>
        <p class="profile-meta">{{ auth()->user()->email }}</p>
        <p class="profile-meta">На Specto с {{ auth()->user()->created_at?->format('d.m.Y') }}</p>
        <div class="profile-actions">
            <a href="{{ route('account.settings') }}" class="icon-btn icon-btn--glyph"><img src="{{ asset('assets/icons/edit.svg') }}" alt=""></a>
        </div>
    </div>
    <div class="stat glass glass--card">
        <span class="stat-value">{{ $continueCount }}</span>
        <span class="stat-label">{{ \App\Support\Plural::form($continueCount, 'незавершённый', 'незавершённых', 'незавершённых') }}</span>
    </div>
    <div class="stat glass glass--card">
        <span class="stat-value">{{ $reviewsCount }}</span>
        <span class="stat-label">{{ \App\Support\Plural::form($reviewsCount, 'отзыв', 'отзыва', 'отзывов') }}</span>
    </div>
    <div class="stat glass glass--card">
        <span class="stat-value">{{ $favoritesCount }}</span>
        <span class="stat-label">в избранном</span>
    </div>
</section>
