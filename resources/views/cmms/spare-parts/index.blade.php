@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Spare Parts Inventory</h2>
    <a href="{{ route('spare-parts.create') }}" class="bg-[#00A8E8] hover:bg-[#0096D6] text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Add Part
    </a>
</div>

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">
    <!-- Filters -->
    <div class="lg:col-span-2 bg-[#0F172A] backdrop-blur-xl border border-[#CBD5E1] rounded-xl p-4">
        <form method="GET" class="space-y-3">
            <div>
                <label class="block text-sm text-[#CBD5E1] mb-1">Show</label>
                <select class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-3 py-2 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="all">All Parts</option>
                    <option value="low" {{ request('low_stock') == '1' ? 'selected' : '' }}>Low Stock Only</option>
                </select>
            </div>
        </form>
    </div>
    
    <div class="self-center text-sm text-[#CBD5E1]">
        Showing {{ $spareParts->total() }} of {{ $spareParts->count() }} parts
    </div>
</div>

<!-- Parts Table -->
<div class="bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl overflow-x-auto">
    <table class="min-w-full">
        <thead>
            <tr class="text-[#CBD5E1] border-b border-[#7F8C8D]">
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
            <tr class="border-b border-[#7F8C8D] hover:bg-[#E2E8F0] transition-colors">
                <td class="p-3 font-medium">{{ $part->part_number }}</td>
                <td class="p-3">{{ $part->name }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-[#00A8E8]/20 text-[#00A8E8] rounded">{{ $part->category }}</span>
                </td>
                <td class="p-3">{{ $part->location_bin }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium {{ $part->isLowStock ? 'bg-[#FF6B00]/20 text-[#FF6B00]' : 'bg-[#00A8E8]/20 text-[#00A8E8]' }} rounded">
                        {{ $part->stock_quantity }}
                    </span>
                </td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-[#FFD700]/20 text-[#F6E05E] rounded">{{ $part->min_stock_level }}</span>
                </td>
                <td class="p-3 text-right text-[#4A5568]">$ {{ number_format($part->unit_cost, 2) }}</td>
                <td class="p-3 text-end">
                    @if($part->isLowStock)
                    <button class="text-[#FF6B00] hover:text-[#FF3d00] text-xs font-medium">Urgent</button>
                    @else
                    <button class="text-[#00A8E8] hover:text-[#0096D6] text-xs font-medium">OK</button>
                    @endif
                    <a href="{{ route('spare-parts.edit', $part->id) }}" class="text-[#00A8E8] hover:text-[#0096D6] text-xs font-medium ml-2">Edit</a>
                    @if(!$part->isLowStock)
                    <form action="{{ route('spare-parts.restock', $part->id) }}" method="POST" class="inline">
                        @csrf
                        <button class="text-[#FFA500] hover:text-[#FF6B00] text-xs font-medium ml-2">Restock</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection