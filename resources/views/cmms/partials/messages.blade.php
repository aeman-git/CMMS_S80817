@if (session('success'))
<div class="bg-[#00A8E8]/10 border-l-4 border-[#00A8E8] text-[#00A8E8] px-4 py-3 rounded-md mb-4 animate-fade-in" role="alert">
    <p class="font-medium text-mono">{{ session('success') }}</p>
</div>
@endif

@if (session('error'))
<div class="bg-[#FF6B00]/10 border-l-4 border-[#FF6B00] text-[#FF6B00] px-4 py-3 rounded-md mb-4 animate-fade-in" role="alert">
    <p class="font-medium text-mono">{{ session('error') }}</p>
</div>
@endif