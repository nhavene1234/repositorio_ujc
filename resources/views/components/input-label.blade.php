@props(['value'])

<label {{ $attributes->merge(['class' => 'uj-label']) }}>
    {{ $value ?? $slot }}
</label>