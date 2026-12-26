@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#00A8E8] text-sm font-medium leading-5 text-[#0F172A] focus:outline-none focus:border-[#00A8E8] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-[#CBD5E1] hover:text-[#00A8E8] hover:border-[#CBD5E1] focus:outline-none focus:text-[#00A8E8] focus:border-[#CBD5E1] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>