@if (session('success'))
<div class="bg-green-500/10 border-l-4 border-green-500 text-green-300 px-4 py-3 rounded-md mb-4 animate-fade-in" role="alert">
    <p class="font-medium">{{ session('success') }}</p>
</div>
@endif

@if (session('error'))
<div class="bg-red-500/10 border-l-4 border-red-500 text-red-300 px-4 py-3 rounded-md mb-4 animate-fade-in" role="alert">
    <p class="font-medium">{{ session('error') }}</p>
</div>
@endif