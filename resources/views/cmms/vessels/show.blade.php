@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Vessel Detail: {{ $vessel->name}}</h2>
    <a href="{{ route('vessels.index') }}" class="text-[#00A8E8] hover:text-[#0096D6] text-sm font-medium transition-colors">← Back to Vessels</a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Vessel Info Card -->
    <div class="lg:col-span-1 bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl p-6">
        <h3 class="text-lg font-bold text-[#0F172A] mb-4">Vessel Information</h3>
        <div class="space-y-3">
            <p class="text-[#4A5568]"><strong>Name:</strong> {{ $vessel->name }}</p>
            <p class="text-[#4A5568]"><strong>IMO:</strong> <span class="font-mono text-[#00A8E8]">{{ $vessel->imo_number }}</span></p>
            <p class="text-[#4A5568]"><strong>Type:</strong> <span class="font-medium text-[#00A8E8]">{{ ucfirst($vessel->vessel_type) }}</span></p>
            <p class="text-[#4A5568]"><strong>Flag:</strong> {{ $vessel->flag }}</p>
            <p class="text-[#4A5568]"><strong>Status:</strong> 
                @switch($vessel->status)
                    @case('active') <span class="px-2 py-1 text-xs font-medium bg-[#00A8E8]/20 text-[#00A8E8] rounded">Active</span>
                    @case('dry_dock') <span class="px-2 py-1 text-xs font-medium bg-[#FF6B00]/20 text-[#FF6B00] rounded">Dry Dock</span>
                    @case('maintenance') <span class="px-2 py-1 text-xs font-medium bg-[#FFA500]/20 text-[#FF6B00] rounded">Maintenance</span>
                @endswitch
            </p>
        </div>
    </div>
    
    <!-- Equipment List -->
    <div class="bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl p-6">
        <h3 class="text-lg font-bold text-[#0F172A] mb-4">Onboard Equipment</h3>
        <p class="text-[#7D858E] text-sm mb-3">Total: {{ $equipment->total() }} items</p>
        <div class="space-y-2">
            @foreach ($equipment as $eq)
            <div class="px-3 py-2 bg-[#0F172A] rounded-lg text-sm">
                <div class="font-medium text-[#E2E8F0]">{{ $eq->name }}</div>
                <div class="text-xs text-[#7D858E]">Code: {{ $eq->code }} | Hours: {{ number_format($eq->running_hours, 1) }}</div>
            </div>
            @endforeach
        </div>
        @if ($equipment->total() === 0)
        <p class="text-center text-[#7D858E] italic pt-4">No equipment registered for this vessel.</p>
        @endif
    </div>
    
</div>
@endsection