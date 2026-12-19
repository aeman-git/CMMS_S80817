@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
    <h2 class="text-2xl font-bold text-gray-100">Equipment & Machinery</h2>
    <a href="{{ route('equipment.create') }}" class="bg-cyan-600 hover:bg-cyan-400 text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Add Equipment
    </a>
</div>
@endif

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full bg-gray-800/50 backdrop-blur-xl border border-gray-700/30 rounded-2xl">
        <thead>
            <tr class="text-left text-gray-300 border-b border-gray-700/40">
                <th class="p-3">Name</th>
                <th class="p-3">Vessel</th>
                <th class="p-3">Category</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($equipment as $eq)
            <tr class="border-b border-gray-700/40 hover:bg-gray-700/30 transition-colors cursor-pointer" onclick="window.location='{{ route('equipment.show', $eq->id) }}'">
                <td class="p-3 font-medium">{{ $eq->name }}</td>
                <td class="p-3">{{ $eq->vessel->name }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-cyan-500/20 text-cyan-300 rounded">{{ $eq->category }}</span>
                </td>
                <td class="p-3">
                    @switch($eq->status)
                        @case('operational') <span class="px-2 py-1 text-xs font-medium bg-green-500/20 text-green-300 rounded">Operational</span>
                        @case('out_of_service') <span class="px-2 py-1 text-xs font-medium bg-red-500/20 text-red-300 rounded">Out of Service</span>
                        @case('maintenance') <span class="px-2 py-1 text-xs font-medium bg-orange-500/20 text-orange-300 rounded">Maintenance</span>
                        @case('retired') <span class="px-2 py-1 text-xs font-medium bg-gray-500/20 text-gray-300 rounded">Retired</span>
                    @endswitch
                </td>
                <td class="p-3 text-end">
                    <a href="{{ route('equipment.show', $eq->id) }}" class="text-cyan-400 hover:text-cyan-300 text-sm font-medium">View</a>
                    <form action="{{ route('equipment.destroy', $eq->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-300 text-xs font-medium" onclick="return confirm('Delete this equipment?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection