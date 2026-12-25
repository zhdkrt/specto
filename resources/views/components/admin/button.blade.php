@props(['href' => null, 'variant' => 'primary'])
<x-primary-button :href="$href" :variant="$variant"
    {{ $attributes->merge(['class' => 'admin-button']) }}>{{ $slot }}</x-primary-button>
