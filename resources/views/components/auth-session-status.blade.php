@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#00A8E8]']) }}>
        {{ $status }}
    </div>
@endif