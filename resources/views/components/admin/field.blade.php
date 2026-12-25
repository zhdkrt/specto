@props(['label', 'name', 'value' => '', 'type' => 'text'])
@php($value = old($name, $value))
<label class="field">
    <span class="field-label">{{ $label }}</span>
    @if ($type === 'textarea')
        <textarea name="{{ $name }}" {{ $attributes->merge(['class' => 'field-input admin-textarea']) }}>{{ $value }}</textarea>
    @else
        <input type="{{ $type }}" name="{{ $name }}"
            @if ($type !== 'file') value="{{ $value }}" @endif
            {{ $attributes->merge(['class' => 'field-input']) }}>
    @endif
</label>
