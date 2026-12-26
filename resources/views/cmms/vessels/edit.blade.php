@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Edit Vessel</h2>
</div>

@section('content')
<div class="bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl p-6 max-w-2xl">
    <form action="{{ route('vessels.update', $vessel->id) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        
        <div>
            <label class="block text-sm text-gray-300 mb-2">Vessel Name</label>
            <input type="text" name="name" value="{{ $vessel->name }}" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">IMO Number</label>
                <input type="text" name="imo_number" value="{{ $vessel->imo_number }}" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Vessel Type</label>
                <select name="vessel_type" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="tugboat" {{ $vessel->vessel_type == 'tugboat' ? 'selected' : '' }}>Tugboat</option>
                    <option value="osv" {{ $vessel->vessel_type == 'osv' ? 'selected' : '' }}>OSV</option>
                    <option value="barge" {{ $vessel->vessel_type == 'barge' ? 'selected' : '' }}>Barge</option>
                    <option value="cargo" {{ $vessel->vessel_type == 'cargo' ? 'selected' : '' }}>Cargo</option>
                    <option value="tanker" {{ $vessel->vessel_type == 'tanker' ? 'selected' : '' }}>Tanker</option>
                    <option value="passenger" {{ $vessel->vessel_type == 'passenger' ? 'selected' : '' }}>Passenger</option>
                    <option value="other" {{ $vessel->vessel_type == 'other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-gray-300 mb-2">Flag</label>
                <input type="text" name="flag" value="{{ $vessel->flag }}" required class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-cyan-400">
            </div>
            <div>
                <label class="block text-sm text-gray-300 mb-2">Status</label>
                <select name="status" class="w-full bg-gray-700 border border-gray-600 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-cyan-400">
                    <option value="active" {{ $vessel->status == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="dry_dock" {{ $vessel->status == 'dry_dock' ? 'selected' : '' }}>Dry Dock</option>
                    <option value="maintenance" {{ $vessel->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                </select>
            </div>
        </div>
        
        <button type="submit" class="w-full bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-ship mr-2 align-middle"></i> Update Vessel
        </button>
    </form>
</div>
@endsection