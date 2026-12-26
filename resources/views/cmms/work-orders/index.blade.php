@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Work Orders</h2>
    <a href="{{ route('work-orders.create') }}" class="bg-[#00A8E8] hover:bg-[#0096D6] text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Create Work Order
    </a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
    <!-- Filters -->
    <div class="lg:col-span-2 bg-[#0F172A] backdrop-blur-xl border border-[#CBD5E1] rounded-xl p-4">
        <form method="GET" class="space-y-3">
            <div>
                <label class="block text-sm text-[#CBD5E1] mb-1">Status</label>
                <select name="status" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="">All Statuses</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="pending_parts" {{ request('status') == 'pending_parts' ? 'selected' : '' }}>Pending Parts</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-[#CBD5E1] mb-1">Priority</label>
                <select name="priority" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="">All Priorities</option>
                    <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                    <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ request('priority') == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-[#CBD5E1] mb-1">Type</label>
                <select name="type" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="">All Types</option>
                    <option value="preventive" {{ request('type') == 'preventive' ? 'selected' : '' }}>Preventive</option>
                    <option value="corrective" {{ request('type') == 'corrective' ? 'selected' : '' }}>Corrective</option>
                    <option value="dry_dock" {{ request('type') == 'dry_dock' ? 'selected' : '' }}>Dry Dock</option>
                </select>
            </div>
        </form>
    </div>
    
    <div class="self-center text-sm text-[#CBD5E1]">
        Showing {{ $workOrders->total() }} of {{ $workOrders->count() }} work orders
    </div>
</div>

<!-- Work Orders Table -->
<div class="bg-[#F8FAFC] backdrop-blur-xl border border-[#CBD5E1] rounded-2xl overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr class="text-[#CBD5E1] border-b border-[#7F8C8D]">
                <th class="p-3 text-left">#</th>
                <th class="p-3 text-left">Vessel</th>
                <th class="p-3 text-left">Equipment</th>
                <th class="p-3 text-left">Title</th>
                <th class="p-3 text-left">Type</th>
                <th class="p-3 text-left">Priority</th>
                <th class="p-3 text-left">Status</th>
                <th class="p-3 text-left">Due Date</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($workOrders as $wo)
            <tr class="border-b border-[#7F8C8D] hover:bg-[#E2E8F0] transition-colors">
                <td class="p-3 font-medium">{{ $wo->wo_number }}</td>
                <td class="p-3">{{ $wo->vessel->name }}</td>
                <td class="p-3">{{ $wo->equipment->name }}</td>
                <td class="p-3">{{ Str::limit($wo->title, 35) }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-[#00A8E8]/20 text-[#00A8E8] rounded">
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
                <td class="p-3 text-sm text-[#4A5568]">{{ \Carbon\Carbon::parse($wo->due_date)->format('M d, Y') }}</td>
                <td class="p-3 text-end">
                    <a href="{{ route('work-orders.show', $wo->id) }}" class="text-[#00A8E8] hover:text-[#0096D6] text-sm font-medium">View</a>
                    @if($wo->status !== 'completed')
                    <form action="{{ route('work-orders.complete', $wo->id) }}" method="POST" class="inline">
                        @csrf @method('POST')
                        <button class="text-[#00A8E8] hover:text-[#0096D6] text-xs font-medium" onclick="return confirm('Mark as completed?')">Complete</button>
                    </form>
                    @endif
                    <form action="{{ route('work-orders.edit', $wo->id) }}" method="GET" class="inline ml-2">
                        <button class="text-[#FFA500] hover:text-[#FF6B00] text-xs font-medium">Edit</button>
                    </form>
                    @if($wo->status !== 'completed')
                    <form action="{{ route('work-orders.complete', $wo->id) }}" method="POST" class="inline">
                        @csrf @method('POST')
                        <button class="text-[#00A8E8] hover:text-[#0096D6] text-xs font-medium" onclick="return confirm('Mark as completed?')">Complete</button>
                    </form>
                    @endif
                    <form action="{{ route('work-orders.edit', $wo->id) }}" method="GET" class="inline ml-2">
                        <button class="text-[#FFA500] hover:text-[#FF6B00] text-xs font-medium">Edit</button>
                    </form>
                    @if($wo->status !== 'completed' && $wo->status !== 'cancelled')
                    <form action="{{ route('work-orders.parts', $wo->id) }}" method="GET" class="inline ml-2">
                        <button class="text-[#FFA500] hover:text-[#FF6B00] text-xs font-medium">Attach Parts</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection