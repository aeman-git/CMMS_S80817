@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Spare Part Details</h2>
    <a href="{{ route('spare-parts.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200 transition-colors">← Back</a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Part Info -->
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Part Information</h3>
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
                <p class="text-gray-400 font-medium">Part Number</p>
                <p class="text-gray-200 font-medium">{{ $part->part_number }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Name</p>
                <p class="text-gray-200 font-medium">{{ $part->name }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Category</p>
                <p class="text-gray-200 font-medium">{{ $part->category }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Location Bin</p>
                <p class="text-gray-200 font-medium">{{ $part->location_bin }}</p>
            </div>
        </div>
        
        <div class="mt-6 grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-400 font-medium">Stock Quantity</p>
                <p class="text-3xl font-bold text-cyan-400">{{ $part->stock_quantity }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Min Stock Level</p>
                <p class="text-3xl font-bold text-yellow-400">{{ $part->min_stock_level }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Unit Cost</p>
                <p class="text-3xl font-bold text-green-400">${{ number_format($part->unit_cost, 2) }}</p>
            </div>
            <div>
                <p class="text-gray-400 font-medium">Low Stock Alert</p>
                <p class="text-sm text-red-300 font-medium">{{ $part->isLowStock ? 'YES - Restock needed' : 'No' }}</p>
            </div>
        </div>
    </div>

    <!-- Part History/Usage -->
    <div class="lg:col-span-2 bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Work Order History</h3>
        @if($workOrders->isNotEmpty())
        <div class="space-y-2 text-sm">
            @foreach ($workOrders as $wo)
            <div class="px-3 py-2 bg-gray-700/50 rounded-lg">
                <p class="font-medium text-gray-100">{{ $wo->wo_number }} - {{ $wo->title }}</p>
                <p class="text-xs text-gray-400">Qty used: {{ $wo->pivot->quantity_used ?? 0 }}</p>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-gray-500 italic">No work order history.</p>
    @endif
</div>
@endsection