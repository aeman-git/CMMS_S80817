@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-[#00A8E8] text-start text-base font-medium text-[#00A8E8] bg-[#0F172A] focus:outline-none focus:text-[#00A8E8] focus:bg-[#1e293b] focus:border-[#00A8E8] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-[#CBD5E1] hover:text-[#00A8E8] hover:bg-[#1e293b] hover:border-[#CBD5E1] focus:outline-none focus:text-[#00A8E8] focus:bg-[#1e293b] focus:border-[#CBD5E1] transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>