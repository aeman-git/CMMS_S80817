@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Work Orders</h2>
    <a href="{{ route('work-orders.create') }}" class="bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Create Work Order
    </a>
</div>
@endif

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
    <!-- Filters -->
    <div class="lg:col-span-2 bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-xl p-4">
        <form method="GET" class="space-y-3">
            <div>
                <label class="block text-sm text-gray-300 mb-1">Status</label>
                <select name="status" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-cyan-400">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="pending_parts" {{ request('status') == 'pending_parts' ? 'selected' : '' }}>Pending Parts</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-1">Priority</label>
                <select name="priority" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-cyan-400">
                    <option value="">All Priorities</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-1">Type</label>
                <select name="type" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-cyan-400">
                    <option value="">All Types</option>
                    <option value="preventive" {{ request('type') == 'preventive' ? 'selected' : '' }}>Preventive</option>
                    <option value="corrective" {{ request('type') == 'corrective' ? 'selected' : '' }}>Corrective</option>
                    <option value="dry_dock" {{ request('type') == 'dry_dock' ? 'selected' : '' }}>Dry Dock</option>
                </select>
            </div>
        </form>
    </div>
    
    <div class="self-center text-sm text-gray-400">
        Showing {{ $workOrders->total() }} of {{ $workOrders->count() }} work orders
    </div>
</div>

<!-- Work Orders Table -->
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr class="text-gray-300 border-b border-gray-700/40">
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Vessel</th>
                <th class="p-3 text-left">Equipment</th>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Priority</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-end">Due Date</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workOrders as $wo)
            <tr class="border-b border-gray-700/40 hover:bg-gray-700/30 transition-colors">
                <td class="p-3 font-medium">{{ $wo->wo_number }}</td>
                <td class="p-3">{{ $wo->vessel->name }}</td>
                <td class="p-3">{{ $wo->equipment->name }}</td>
                <td class="p-3">{{ Str::limit($wo->title, 35) }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium {{ $wo->getTypeColorAttribute() }} rounded">
                        {{ $wo->getTypeLabelAttribute() }}
                    </span>
                </td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium {{ $wo->getPriorityColorAttribute() }} rounded">
                        {{ $wo->getPriorityLabelAttribute() }}
                    </span>
                </td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium {{ $wo->getStatusColorAttribute() }} rounded">
                        {{ $wo->getStatusLabelAttribute() }}
                    </span>
                </td>
                <td class="p-3 text-sm text-gray-400">{{ \Carbon\Carbon::parse($wo->due_date)->format('M d, Y') }}</td>
                <td class="p-3 text-end">
                    <a href="{{ route('work-orders.show', $wo->id) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium">View</a>
                    @if($wo->status !== 'completed')
                    <form action="{{ route('work-orders.complete', $wo->id) }}" method="POST" class="inline">
                        @csrf @method('POST')
                        <button class="text-green-400 hover:text-green-300 text-xs font-medium" onclick="return confirm('Mark as completed?')">Complete</button>
                    </form>
                    @endif
                    <form action="{{ route('work-orders.edit', $wo->id) }}" method="GET" class="inline ml-2">
                        <button class="text-yellow-400 hover:text-yellow-300 text-xs font-medium">Edit</button>
                    </form>
                    @if($wo->status !== 'completed' && $wo->status !== 'cancelled')
                    <form action="{{ route('work-orders.parts', $wo->id) }}" method="GET" class="inline ml-2">
                        <button class="text-orange-400 hover:text-orange-300 text-xs font-medium">Attach Parts</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection