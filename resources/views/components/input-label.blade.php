@props(['value'])

<label {{ $attributes->merge(['class' => 'simpus-label']) }}>
    {{ $value ?? $slot }}
</label>
