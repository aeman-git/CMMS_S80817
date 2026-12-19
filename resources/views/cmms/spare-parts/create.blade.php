@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Add New Spare Part</h2>
</div>
@endif

@section('content')
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 max-w-xl">
    <form action="{{ route('spare-parts.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Part Number</label>
            <input type="text" name="part_number" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
        </div>
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Part Name</label>
            <input type="text" name="name" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Category</label>
                <input type="text" name="category" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Location Bin</label>
                <input type="text" name="location_bin" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Stock Quantity</label>
                <input type="number" name="stock_quantity" required min="0" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Min Stock Level</label>
                <input type="number" name="min_stock_level" required min="0" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Unit Cost</label>
            <input type="number" name="unit_cost" required step="0.01" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
        </div>
        
        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-plus mr-2 align-middle"></i> Add Spare Part
        </button>
    </form>
</div>