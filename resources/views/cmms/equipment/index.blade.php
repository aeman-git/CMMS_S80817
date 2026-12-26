@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Equipment & Machinery</h2>
    <a href="{{ route('equipment.create') }}" class="bg-[#00A8E8] hover:bg-[#0096D6] text-white font-medium px-4 py-2 rounded-lg transition-colors">
        <i class="ti-plus mr-2 align-middle"></i> Add Equipment
    </a>
</div>

@section('content')
<div class="overflow-x-auto">
    <table class="min-w-full bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl">
        <thead>
            <tr class="text-[#CBD5E1] border-b border-[#7F8C8D]">
                <th class="p-3">Name</th>
                <th class="p-3">Vessel</th>
                <th class="p-3">Category</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($equipment as $eq)
            <tr class="border-b border-[#7F8C8D] hover:bg-[#E2E8F0] transition-colors cursor-pointer" onclick="window.location='{{ route('equipment.show', $eq->id) }}'">
                <td class="p-3 font-medium">{{ $eq->name }}</td>
                <td class="p-3">{{ $eq->vessel->name }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 text-xs font-medium bg-[#00A8E8]/20 text-[#00A8E8] rounded">{{ $eq->category }}</span>
                </td>
                <td class="p-3">
                    @switch($eq->status)
                        @case('operational') <span class="px-2 py-1 text-xs font-medium bg-[#00A8E8]/20 text-[#00A8E8] rounded">Operational</span>
                        @case('out_of_service') <span class="px-2 py-1 text-xs font-medium bg-[#FF6B00]/20 text-[#FF6B00] rounded">Out of Service</span>
                        @case('maintenance') <span class="px-2 py-1 text-xs font-medium bg-[#FFA500]/20 text-[#FF6B00] rounded">Maintenance</span>
                        @case('retired') <span class="px-2 py-1 text-xs font-medium bg-[#7F8C8D]/20 text-[#7F8C8D] rounded">Retired</span>
                    @endswitch
                </td>
                <td class="p-3 text-end">
                    <a href="{{ route('equipment.show', $eq->id) }}" class="text-[#00A8E8] hover:text-[#0096D6] text-sm font-medium">View</a>
                    <form action="{{ route('equipment.destroy', $eq->id) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button class="text-[#FF6B00] hover:text-[#FF3d00] text-xs font-medium" onclick="return confirm('Delete this equipment?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection