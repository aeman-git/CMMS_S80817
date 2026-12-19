@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Vessel Detail: {{ $vessel->name}}</h2>
    <a href="{{ route('vessels.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200 transition-colors">← Back to Vessels</a>
</div>
@endif

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Vessel Info Card -->
    <div class="lg:col-span-1 bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Vessel Information</h3>
        <div class="space-y-3">
            <p class="text-gray-300"><strong>Name:</strong> {{ $vessel->name }}</p>
            <p class="text-gray-300"><strong>IMO:</strong> {{ $vessel->imo_number }}</p>
            <p class="text-gray-300"><strong>Type:</strong> <span class="font-medium">{{ ucfirst($vessel->vessel_type) }}</span></p>
            <p class="text-gray-300"><strong>Flag:</strong> {{ $vessel->flag }}</p>
            <p class="text-gray-300"><strong>Status:</strong> 
                @switch($vessel->status)
                    @case('active') <span class="px-2 py-1 text-xs font-medium bg-green-500/20 text-green-300 rounded">Active</span>
                    @case('dry_dock') <span class="px-2 py-1 text-xs font-medium bg-yellow-500/20 text-yellow-300 rounded">Dry Dock</span>
                    @case('maintenance') <span class="px-2 py-1 text-xs font-medium bg-orange-500/20 text-orange-300 rounded">Maintenance</span>
                @endswitch
            </p>
        </div>
    </div>
    
    <!-- Equipment List -->
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Onboard Equipment</h3>
        <p class="text-sm text-gray-400 mb-3">Total: {{ $equipment->total() }} items</p>
        <div class="space-y-2">
            @foreach ($equipment as $eq)
            <div class="px-3 py-2 bg-gray-700/50 rounded-lg text-sm">
                <div class="font-medium text-gray-100">{{ $eq->name }}</div>
                <div class="text-xs text-gray-400">Code: {{ $eq->code }} | Hours: {{ number_format($eq->running_hours, 1) }}</div>
            </div>
            @endforeach
        </div>
        @if ($equipment->total() === 0)
        <p class="text-center text-gray-500 italic pt-4">No equipment registered for this vessel.</p>
        @endif
    </div>
    
</div>
@endsection