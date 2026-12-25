<div class="account-list" wire:loading.class="account-list--loading">
    @if ($status)
        <p class="form-status" role="status">{{ $status }}</p>
    @endif
    <label class="cab-filter">
        <span class="cab-filter-label">Фильтр</span>
        <span class="select"><select wire:model.live="filter">
                <option value="">Все</option>
                <option value="movie">Фильмы</option>
                <option value="series">Сериалы</option>
            </select><img class="select-icon" src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""></span>
    </label>
    @error('filter')
        <p class="field-error">{{ $message }}</p>
    @enderror
    @include('livewire.account.' . $section)
    {{ $rows->links('livewire.pagination') }}
</div>
