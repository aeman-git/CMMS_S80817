@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#0F172A]']) }}>
    {{ $value ?? $slot }}
</label>