@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-cafe-brown']) }}>
    {{ $value ?? $slot }}
</label>
