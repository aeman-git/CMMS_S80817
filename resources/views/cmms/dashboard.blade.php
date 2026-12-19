@extends('layouts.app')

@section('header')
<div class="flex items-center gap-4">
    <div class="p-4 rounded-xl bg-gray-800/50 backdrop-blur-sm">
        <i class="ti-home text-2xl text-cyan-400"></i>
        <div>
            <p class="text-sm text-gray-400">Active Vessels</p>
            <p class="text-3xl font-bold text-white">{{ $activeVessels }}</p>
        </div>
    </div>
    <div class="p-4 rounded-xl bg-gray-800/50 backdrop-blur-sm">
        <i class="ti-alert-circle text-2xl text-orange-400"></i>
        <div>
            <p class="text-sm text-gray-400">Open Work Orders</p>
            <p class="text-3xl font-bold text-white">{{ $openWorkOrders }}</p>
        </div>
    </div>
    <div class="p-4 rounded-xl bg-gray-800/50 backdrop-blur-sm">
        <i class="ti-alarm text-2xl text-red-400"></i>
        <div>
            <p class="text-sm text-gray-400">Overdue Maintenance</p>
            <p class="text-3xl font-bold text-white">{{ $overdueWorkOrders }}</p>
        </div>
    </div>
    <div class="p-4 rounded-xl bg-gray-800/50 backdrop-blur-sm">
        <i class="ti-alert-triangle text-2xl text-yellow-400"></i>
        <div>
            <p class="text-sm text-gray-400">Low Stock Alerts</p>
            <p class="text-3xl font-bold text-white">{{ $lowStockParts }}</p>
        </div>
    </div>
</div>
@endsection

@section('content')

<!-- KPI Cards Section -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @if ($activeVessels > 0)
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 hover:shadow-lg hover:shadow-gray-800/30 transition-all cursor-pointer" onclick="window.location.href='{{ route('vessels.index') }}'">
        <div class="flex items-start gap-3">
            <div class="bg-cyan-600/20 rounded-lg p-3 flex-shrink-0">
                <i class="ti-ship text-xl text-cyan-400"></i>
            </div>
            <div>
                <p class="text-sm text-gray-300">Active Vessels</p>
                <p class="text-2xl font-bold text-white">{{ $activeVessels }}</p>
            </div>
        </div>
    </div>
    @endif
    @if ($openWorkOrders > 0 || true)
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 hover:shadow-lg hover:shadow-gray-800/30 transition-all">
        <div class="flex items-start gap-3">
            <div class="bg-orange-600/20 rounded-lg p-3 flex-shrink-0">
                <i class="ti-alert-circle text-xl text-orange-400"></i>
            </div>
            <div>
                <p class="text-sm text-gray-300">Open Work Orders</p>
                <p class="text-2xl font-bold text-white">{{ $openWorkOrders }}</p>
            </div>
        </div>
    </div>
    @endif
    @if ($overdueWorkOrders > 0 || true)
    <div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 hover:shadow-lg hover:shadow-gray-800/30 transition-all">
        <div class="flex items-start gap-3">
            <div class="bg-red-600/20 rounded-lg p-3 flex-shrink-0">
                <i class="ti-alarm text-xl text-red-400"></i>
            </div>
            <div>
                <p class="text-sm text-gray-300">Overdue Maintenance</p>
                <p class="text-2xl font-bold text-white">{{ $overdueWorkOrders }}</p>
            </div>
        </div>
    </div>
    @endif
    @if ($lowStockParts > 0 || true)
    <div class="bg-gray-800/50 backdrop-blur-xl border border-yellow-500/30 rounded-2xl p-6 hover:shadow-lg hover:shadow-gray-800/30 transition-all">
        <div class="flex items-start gap-3">
            <div class="bg-yellow-600/20 rounded-lg p-3 flex-shrink-0">
                <i class="ti-alert-triangle text-xl text-yellow-400"></i>
            </div>
            <div>
                <p class="text-sm text-gray-300">Low Stock Alerts</p>
                <p class="text-2xl font-bold text-white">{{ $lowStockParts }}</p>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Critical Work Orders Section -->
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 mb-6">
    <div class="flex items-between justify-between mb-4">
        <h2 class="text-xl font-bold text-gray-100">Critical Work Orders</h2>
        <a href="{{ route('work-orders.index') }}" class="text-sm text-cyan-300 hover:text-cyan-400 transition-colors">View All</a>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="text-gray-300 border-b border-gray-700/40">
                    <th class="p-3 text-left">#</th>
                    <th class="p-3 text-left">Vessel</th>
                    <th class="p-3 text-left">Equipment</th>
                    <th class="p-3 text-left">Title</th>
                    <th class="p-3 text-left">Priority</th>
                    <th class="p-3 text-left">Due Date</th>
                    <th class="p-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($criticalWorkOrders as $wo)
                <tr class="border-b border-gray-700/40 hover:bg-gray-700/30 transition-colors">
                    <td class="p-3 font-medium">{{ $wo->wo_number }}</td>
                    <td class="p-3">{{ $wo->vessel->name }}</td>
                    <td class="p-3">{{ $wo->equipment->name }}</td>
                    <td class="p-3">{{ Str::limit($wo->title, 30) }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs font-medium bg-red-500/20 text-red-300 rounded">
                            {{ ucfirst($wo->getPriorityLabelAttribute()) }}
                        </span>
                    </td>
                    <td class="p-3 text-sm text-gray-400">{{ $wo->due_date }}</td>
                    <td class="p-3">
                        <span class="px-2 py-1 text-xs font-medium bg-gray-700/50 rounded">
                            {{ $wo->getStatusLabelAttribute() }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection