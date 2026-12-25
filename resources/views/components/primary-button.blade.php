@props(['href' => null, 'variant' => 'primary'])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'btn btn-' . $variant]) }}>
    @else
        <button {{ $attributes->merge(['class' => 'btn btn-' . $variant, 'type' => 'submit']) }}>
@endif
<span class="btn-glow"></span>
<span class="btn-disc"></span>
<span class="btn-fill"></span>
<span class="btn-label">{{ $slot }}</span>
@if ($href)
    </a>
@else
    </button>
@endif
