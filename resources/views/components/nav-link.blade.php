@props(['active'])

@php
$classes = ($active ?? false)
            ? 'simpus-nav-link simpus-nav-link-active'
            : 'simpus-nav-link';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
