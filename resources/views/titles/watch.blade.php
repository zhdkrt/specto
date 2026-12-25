@extends('layouts.app', ['pageTitle' => 'Смотреть ' . $title->title . ' – Specto'])
@section('content')
    <section class="watch-page">
        <a class="text-link" href="{{ route('titles.show', $title) }}">К описанию</a>
        <div class="watch-heading">
            <h1>{{ $title->title }}</h1>
            @if ($episode)
                <p class="field-hint">Сезон {{ $episode->season->number }} · {{ $episode->name ? $episode->number . '. ' : '' }}{{ $episode->displayName() }}</p>@else<p class="field-hint">Фильм · {{ $title->yearLabel() }}</p>
            @endif
        </div>
        @if ($available)
            <div class="specto-player is-paused js-player"  tabindex="0" role="region">
                @php($playerConfig = ['position' => $position, 'duration' => $video->duration_seconds, 'serverTime' => (int) floor(microtime(true) * 1000), 'progressUrl' => route('titles.progress', ['title' => $title, 'episode' => $episode?->id])])
                <script type="application/json" id="player-config">@json($playerConfig)</script>
                @php($playerPoster = $episode?->still_path ?: $title->backdrop_path)
                <video class="watch-player" controls playsinline preload="metadata"
                    @if ($playerPoster) poster="{{ asset('storage/' . $playerPoster) }}" @endif>
                    <source src="{{ route('titles.stream', ['title' => $title, 'episode' => $episode?->id]) }}"
                        type="{{ str_ends_with(strtolower($video->file_path), '.webm') ? 'video/webm' : 'video/mp4' }}">
                    Ваш браузер не поддерживает воспроизведение видео.
                </video>
                <div class="player-ui" hidden>
                    <div class="player-topbar">
                        <div class="player-episode-slot js-episode-slot" ></div><span class="player-brand"><img src="{{ asset('assets/icons/logo.svg') }}" alt=""
                                width="24" height="24">Specto</span>
                    </div>
                    <x-primary-button class="player-center js-play" type="button" ><x-player-icon name="play" /></x-primary-button>
                    <div class="player-loading js-loading" hidden  role="status"><span></span><span
                            class="player-sr">Загрузка видео</span></div>
                    <p class="player-message js-player-message"  role="status" hidden></p>
                    <div class="player-controls">
                        <div class="player-timeline"><span class="player-buffer js-buffer" ></span><input
                                class="player-range player-seek js-seek"  type="range" min="0" max="0"
                                step="0.1" value="0" disabled></div>
                        <div class="player-toolbar">
                            <button class="player-button js-play" type="button" 
                                title="Воспроизвести / пауза (Пробел)"><x-player-icon name="play"
                                    class="js-play-icon" /><x-player-icon name="pause" class="js-pause-icon" hidden /></button>
                            <button class="player-button player-skip js-skip-back" type="button"  title="Назад на 10 секунд"><x-player-icon
                                    name="backward" /></button>
                            <button class="player-button player-skip js-skip-forward" type="button"  title="Вперёд на 10 секунд"><x-player-icon
                                    name="forward" /></button>
                            <div class="player-volume"><button class="player-button js-mute" type="button"  title="Звук (M)"><x-player-icon name="volume"
                                        class="js-volume-icon" /><x-player-icon name="muted" class="js-muted-icon"
                                        hidden /></button><input class="player-range js-volume"  type="range"
                                    min="0" max="1" step="0.05" value="1">
                            </div>
                            <span class="player-time"><span class="js-current-time">0:00</span><span class="player-time-divider">
                                    / </span><span class="js-total-time">0:00</span></span>
                            <div class="player-toolbar-end"><label class="player-speed"><span class="player-sr">Скорость
                                        воспроизведения</span><select class="js-speed">
                                        @foreach ([0.5, 0.75, 1, 1.25, 1.5, 2] as $speed)
                                            <option value="{{ $speed }}" @selected($speed === 1)>
                                                {{ $speed }}×</option>
                                        @endforeach
                                    </select>
                                </label>
                                <button class="player-button js-fullscreen" type="button"  title="Полноэкранный режим (F)"><x-player-icon
                                        name="fullscreen" class="js-enter-fullscreen" /><x-player-icon name="exit-fullscreen"
                                        class="js-exit-fullscreen" hidden /></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="watch-player-foot">
                <p class="field-hint js-progress-status"  role="status">Прогресс просмотра сохраняется автоматически.</p>
            </div>
        @else
            <div class="watch-unavailable glass glass--card">
                <h2>Видео пока недоступно</h2>
                <p>Попробуйте вернуться к просмотру позднее.</p><x-primary-button :href="route('titles.show', $title)">К
                    описанию</x-primary-button>
            </div>
        @endif
        @if ($episode)
            <section class="watch-episodes glass glass--card js-episode-fallback" >
                <div class="watch-episodes-heading">
                    <h2>Сезоны и серии</h2><span class="field-hint">Сейчас: сезон {{ $episode->season->number }}, серия
                        {{ $episode->number }}</span>
                </div>
                <form class="watch-episode-form js-episode-form" action="{{ route('titles.watch', $title) }}" method="get"
                    >
                    <label class="field js-season-field"  hidden><span class="field-label">Сезон</span><select
                            class="field-input js-season" >
                            @foreach ($episodes->groupBy('season_id') as $seasonEpisodes)
                                @php($itemSeason = $seasonEpisodes->first()->season)
                                <option value="{{ $itemSeason->id }}" @selected($itemSeason->id === $episode->season_id)>Сезон
                                    {{ $itemSeason->number }}@if ($itemSeason->name)
                                        · {{ $itemSeason->name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field"><span class="field-label">Серия</span><select class="field-input js-episode"
                            name="episode" >
                            @foreach ($episodes->groupBy('season_id') as $seasonEpisodes)
                                <optgroup label="Сезон {{ $seasonEpisodes->first()->season->number }}">
                                    @foreach ($seasonEpisodes as $item)
                                        <option value="{{ $item->id }}" class="season-{{ $item->season_id }}"
                                            @selected($item->id === $episode->id) @disabled(!in_array($item->id, $availableEpisodeIds, true))>{{ $item->name ? $item->number . '. ' : '' }}{{ $item->displayName() }}{{ in_array($item->id, $availableEpisodeIds, true) ? '' : ' · Видео недоступно' }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </label>
                    <x-primary-button type="submit" class="player-episode-submit"
                        title="Смотреть выбранную серию"><span class="player-episode-submit-text">Смотреть
                            серию</span><x-player-icon name="play" /></x-primary-button>
                </form>
            </section>
            <nav class="watch-episode-navigation">
                @if ($previousEpisode)
                    <x-primary-button variant="ghost" :href="route('titles.watch', ['title' => $title, 'episode' => $previousEpisode->id])"><x-player-icon name="previous" />Предыдущая
                        серия</x-primary-button>
                    @endif @if ($nextEpisode)
                        <x-primary-button variant="ghost" :href="route('titles.watch', ['title' => $title, 'episode' => $nextEpisode->id])">Следующая серия<x-player-icon
                                name="next" /></x-primary-button>
                    @endif
            </nav>
        @endif
    </section>
@endsection
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/player.css') }}?v={{ filemtime(public_path('css/player.css')) }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/player.js') }}?v={{ filemtime(public_path('js/player.js')) }}" defer></script>
@endpush
