<section class="catalog" @if (!empty($id)) id="{{ $id }}" @endif>
    <div class="section-head">
        <h2>{{ $heading }}</h2>
        <p>{{ $lead }}</p>
    </div>
    @if ($titles->isEmpty())
        <p class="empty-state">Пока здесь пусто.</p>
    @else
        <div class="movie-row">
            @foreach ($titles as $title)
                <x-poster :title="$title" :badge="(bool) ($badge ?? false)" :light="$loop->first && ($badge ?? false)" />
            @endforeach
        </div>
    @endif
</section>
