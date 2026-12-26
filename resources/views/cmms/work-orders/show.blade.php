@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Work Order: {{ $workOrder->wo_number}}</h2>
    <a href="{{ route('work-orders.index') }}" class="text-sm text-cyan-300 hover:text-cyan-200 transition-colors">← Back</a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <!-- Work Order Details -->
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Work Order Details</h3>
        <div>
            <p class="text-gray-400 font-medium">WO Number</p>
            <p class="text-gray-200 font-medium">{{ $workOrder->wo_number }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Vessel</p>
            <p class="text-gray-200 font-medium">{{ $workOrder->vessel->name }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Equipment</p>
            <p class="text-gray-200 font-medium">{{ $workOrder->equipment->name }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Title</p>
            <p class="text-gray-200 font-medium">{{ $workOrder->title }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Type</p>
            <p class="text-gray-200 font-medium">
                <span class="px-2 py-1 text-xs font-medium {{ $workOrder->getTypeColorAttribute() }} rounded">
                    {{ $workOrder->getTypeLabelAttribute() }}
                </span>
            </p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Priority</p>
            <p class="text-gray-200 font-medium">
                <span class="px-2 py-1 text-xs font-medium {{ $workOrder->getPriorityColorAttribute() }} rounded">
                    {{ $workOrder->getPriorityLabelAttribute() }}
                </span>
            </p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Status</p>
            <p class="text-gray-200 font-medium">
                <span class="px-2 py-1 text-xs font-medium {{ $workOrder->getStatusColorAttribute() }} rounded">
                    {{ $workOrder->getStatusLabelAttribute() }}
                </span>
            </p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Assigned To</p>
            <p class="text-gray-200 font-medium">{{ $workOrder->assigned_to ?: 'Unassigned' }}</p>
        </div>
        <div>
            <p class="text-gray-400 font-medium">Due Date</p>
            <p class="text-gray-200 font-medium">{{ \Carbon\Carbon::parse($workOrder->due_date)->format('M d, Y') }}</p>
        </div>
    </div>

    <!-- Attached Parts -->
    <div class="lg:col-span-2 bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-300 mb-4">Attached Spare Parts</h3>
        @if($workOrder->parts->isNotEmpty())
        <div class="space-y-3">
            @foreach ($workOrder->parts as $woPart)
            <div class="px-3 py-2 bg-gray-700/50 rounded-lg">
                <div class="font-medium text-gray-100">{{ $woPart->sparePart->name }}</p>
                <div class="text-xs text-gray-400">Quantity used: {{ $woPart->quantity_used }}</div>
                <div class="text-xs text-gray-400">Remaining in stock: {{ $woPart->sparePart->stock_quantity }}</div>
            </div>
            @endforeach
        </div>
        @else
        <p class="text-center text-gray-500 italic pt-4">No spare parts attached.</p>
        @endif
    </div>
</div>
@endsection