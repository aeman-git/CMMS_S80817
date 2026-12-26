@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Equipment Details</h2>
    <a href="{{ route('equipment.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200 transition-colors">← Back</a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    
    <!-- Equipment Info -->
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Equipment Information</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400 font-medium">Name</p>
                <p class="text-gray-200 font-medium">{{ $equipment->name }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Code</p>
                <p class="text-gray-200 font-medium">{{ $equipment->code }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Category</p>
                <p class="text-gray-200 font-medium">{{ $equipment->category }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Manufacturer</p>
                <p class="text-gray-200 font-medium">{{ $equipment->manufacturer }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Serial Number</p>
                <p class="text-gray-200 font-medium">{{ $equipment->serial_number }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Vessel</p>
                <p class="text-gray-200 font-medium">{{ $equipment->vessel->name }}</p>
            </div>
        </div>
        
        <div class="mt-6 pt-6 border-t border-gray-700/30">
            <p class="text-gray-400 font-medium">Running Hours</p>
            <p class="text-3xl font-bold text-cyan-400">{{ number_format($equipment->running_hours, 1) }}</p>
            <p class="text-sm text-gray-500">Next service at: {{ number_format($equipment->next_service_hours, 1) }} hours</p>
        </div>
    </div>
    
    <!-- Equipment Status -->
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Equipment Status</h3>
        <div class="p-4 rounded-lg" style="background: ${$equipment->status === 'operational' ? 'rgba(34, 197, 94, 0.2)' : 'rgba(239, 68, 68, 0.2)'}">
            <p class="font-medium text-sm ${$equipment->status === 'operational' ? 'text-green-300' : 'text-red-300'}">
                {{ ucfirst($equipment->status) }}
            </p>
        </div>
    </div>
</div>
@endsection