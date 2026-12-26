@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-gray-100">Vessels & Fleet</h2>
    <a href="{{ route('vessels.create') }}" class="bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Add Vessel
    </a>
</div>

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl">
        <thead>
            <tr class="text-left text-gray-300 border-b border-gray-700/40">
                <th class="p-3">Name</th>
                <th class="p-3">IMO</th>
                <th class="p-3">Type</th>
                <th class="p-3">Flag</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vessels as $vessel)
            <tr class="border-b border-gray-700/40 hover:bg-gray-700/30 transition-colors cursor-pointer" onclick="window.location='{{ route('vessels.show', $vessel->id) }}'">
                <td class="p-3 font-medium">{{ $vessel->name }}</td>
                <td class="p-3">{{ $vessel->imo_number }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-cyan-500/20 text-cyan-300 rounded">
                        {{ ucfirst($vessel->vessel_type) }}
                    </span>
                </td>
                <td class="p-3">{{ $vessel->flag }}</td>
                <td class="p-3">
                    @switch($vessel->status)
                        @case('active')
                        <span class="px-2 py-1 text-xs font-medium bg-green-500/20 text-green-300 rounded">Active</span>
                        @case('dry_dock')
                        <span class="px-2 py-1 text-xs font-medium bg-yellow-500/20 text-yellow-300 rounded">Dry Dock</span>
                        @case('maintenance')
                        <span class="px-2 py-1 text-xs font-medium bg-orange-500/20 text-orange-300 rounded">Maintenance</span>
                    @endswitch
                </td>
                <td class="p-3 text-end">
                    <a href="{{ route('vessels.show', $vessel->id) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection