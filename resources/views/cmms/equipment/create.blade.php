@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Add New Equipment</h2>
</div>
@endif

@section('content')
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 max-w-3xl">
    <form action="{{ route('equipment.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Vessel</label>
            <select name="vessel_id" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                <option value="">Select a vessel</option>
                @foreach (Vessel::active() as $vessel)
                <option value="{{ $vessel->id }}" {{ request('vessel_id') == $vessel->id ? 'selected' : '' }}>{{ $vessel->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Equipment Name</label>
                <input type="text" name="name" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Equipment Code</label>
                <input type="text" name="code" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Category</label>
                <input type="text" name="category" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Manufacturer</label>
                <input type="text" name="manufacturer" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Status</label>
                <select name="status" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="operational">Operational</option>
                    <option value="out_of_service">Out of Service</option>
                    <option value="maintenance">Maintenance</option>
                    <option value="retired">Retired</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Serial Number</label>
                <input type="text" name="serial_number" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Running Hours</label>
                <input type="number" name="running_hours" required min="0" step="0.1" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Next Service Hours</label>
                <input type="number" name="next_service_hours" required min="0" step="0.1" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
        </div>
        
        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-plus mr-2 align-middle"></i> Add Equipment
        </button>
    </form>
</div>