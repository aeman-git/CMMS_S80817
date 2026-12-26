@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Edit Spare Part</h2>
</div>

@section('content')
<div class="bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl p-6 max-w-xl">
    <form action="{{ route('spare-parts.update', $part->id) }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Part Number</label>
            <input type="text" name="part_number" value="{{ $part->part_number }}" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
        </div>
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Part Name</label>
            <input type="text" name="name" value="{{ $part->name }}" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Category</label>
                <input type="text" name="category" value="{{ $part->category }}" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Location Bin</label>
                <input type="text" name="location_bin" value="{{ $part->location_bin }}" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Stock Quantity</label>
                <input type="number" name="stock_quantity" value="{{ $part->stock_quantity }}" required min="0" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus-border-[#00A8E8]">
            </div>
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Min Stock Level</label>
                <input type="number" name="min_stock_level" value="{{ $part->min_stock_level }}" required min="0" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
        </div>
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Unit Cost</label>
            <input type="number" name="unit_cost" value="{{ $part->unit_cost }}" required step="0.01" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
        </div>
        
        <button type="submit" class="w-full bg-[#00A8E8] hover:bg-[#0096D6] text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-plus mr-2 align-middle"></i> Update Spare Part
        </button>
    </form>
</div>
@endsection