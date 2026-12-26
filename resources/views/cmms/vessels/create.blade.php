@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Add New Vessel</h2>
</div>

@section('content')
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 max-w-2xl">
    <form action="{{ route('vessels.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Vessel Name</label>
            <input type="text" name="name" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">IMO Number</label>
                <input type="text" name="imo_number" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Vessel Type</label>
                <select name="vessel_type" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="tugboat">Tugboat</option>
                    <option value="osv">OSV</option>
                    <option value="barge">Barge</option>
                    <option value="cargo">Cargo</option>
                    <option value="tanker">Tanker</option>
                    <option value="passenger">Passenger</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Flag</label>
                <input type="text" name="flag" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Status</label>
                <select name="status" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="active">Active</option>
                    <option value="dry_dock">Dry Dock</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
        </div>
        
        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-ship mr-2 align-middle"></i> Create Vessel
        </button>
    </form>
</div>
@endsection