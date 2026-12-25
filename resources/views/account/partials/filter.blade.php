<form method="get" onsubmit="return false">
    <label class="cab-filter">
        <span class="cab-filter-label">Фильтр</span>
        <span class="select">
            <select name="filter">
                <option value="" @selected(request('filter', '') === '')>Все</option>
                <option value="movie" @selected(request('filter') === 'movie')>Фильмы</option>
                <option value="series" @selected(request('filter') === 'series')>Сериалы</option>
            </select>
            <img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt="">
        </span>
    </label>
</form>
