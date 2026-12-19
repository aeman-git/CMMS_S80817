@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Spare Parts Inventory</h2>
    <a href="{{ route('spare-parts.create') }}" class="bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Add Part
    </a>
</div>
@endif

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
    <!-- Filters -->
    <div class="lg:col-span-2 bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-xl p-4">
        <form method="GET" class="space-y-3">
            <div>
                <label class="block text-sm text-gray-300 mb-1">Show</label>
                <select class="w-full bg-gray-700 border border-gray-600 rounded-lg px-3 py-2 text-white focus:outline-none focus:border-cyan-400">
                    <option value="all">All Parts</option>
                    <option value="low" {{ request('low_stock') == '1' ? 'selected' : '' }}>Low Stock Only</option>
                </select>
            </div>
        </form>
    </div>
    
    <div class="self-center text-sm text-gray-400">
        Showing {{ $spareParts->total() }} of {{ $spareParts->count() }} parts
    </div>
</div>

<!-- Parts Table -->
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr class="text-gray-300 border-b border-gray-700/40">
                <th class="p-3 text-left">Part #</th>
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Category</th>
                <th class="p-3 text-left">Location</th>
                <th class="p-3 text-left">Stock</th>
                <th class="p-3 text-left">Min Stock</th>
                <th class="p-3 text-left">Unit Cost</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($spareParts as $part)
            <tr class="border-b border-gray-700/40 hover:bg-gray-700/30 transition-colors">
                <td class="p-3 font-medium">{{ $part->part_number }}</td>
                <td class="p-3">{{ $part->name }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-cyan-500/20 text-cyan-300 rounded">{{ $part->category }}</span>
                </td>
                <td class="p-3">{{ $part->location_bin }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium {{ $part->isLowStock ? 'bg-red-400/20 text-red-300' : 'bg-green-400/20 text-green-300' }} rounded">
                        {{ $part->stock_quantity }}
                    </span>
                </td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-yellow-400/20 text-yellow-300 rounded">{{ $part->min_stock_level }}</span>
                </td>
                <td class="p-3 text-right text-gray-300">$ {{ number_format($part->unit_cost, 2) }}</td>
                <td class="p-3 text-end">
                    @if($part->isLowStock)
                    <button class="text-red-400 hover:text-red-300 text-xs font-medium">Urgent</button>
                    @else
                    <button class="text-green-400 hover:text-green-300 text-xs font-medium">OK</button>
                    @endif
                    <a href="{{ route('spare-parts.edit', $part->id) }}" class="text-cyan-400 hover:text-cyan-300 text-xs font-medium ml-2">Edit</a>
                    @if(!$part->isLowStock)
                    <form action="{{ route('spare-parts.restock', $part->id) }}" method="POST" class="inline">
                        @csrf
                        <button class="text-yellow-400 hover:text-yellow-300 text-xs font-medium ml-2">Restock</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection