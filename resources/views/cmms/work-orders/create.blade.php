@extends('layouts.app')

@section('header')
<div class="flex items-center justify-between">
@endsection
    <h2 class="text-2xl font-bold text-[#0F172A]">Create Work Order</h2>
</div>

@section('content')
<div class="bg-[#F8FAFC] border border-[#CBD5E1] rounded-2xl p-6 max-w-3xl">
    <form action="{{ route('work-orders.store') }}" method="POST" class="space-y-4">
        @csrf
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Vessel</label>
            <select name="vessel_id" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#00A8E8]">
                <option value="">Select a vessel</option>
                @foreach (Vessel::active() as $vessel)
                <option value="{{ $vessel->id }}">{{ $vessel->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Equipment</label>
            <select name="equipment_id" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#00A8E8]">
                <option value="">Select equipment</option>
                @foreach (Equipment::where('status', 'operational')->get() as $eq)
                <option value="{{ $eq->id }}">{{ $eq->name }} ({{ $eq->code }})</option>
                @endforeach
            </select>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">WO Number</label>
                <input type="text" name="wo_number" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Title</label>
                <input type="text" name="title" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
        </div>
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Description</label>
            <textarea name="description" rows="3" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8] resize-none"></textarea>
        </div>
        
        <div class="grid grid-cols-3 gap-4">
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Type</label>
                <select name="type" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="preventive">Preventive</option>
                    <option value="corrective">Corrective</option>
                    <option value="dry_dock">Dry Dock</option>
                </select>
            </div>
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Priority</label>
                <select name="priority" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#00A8E8]">
                    <option value="low">Low</option>
                    <option value="medium">Medium</option>
                    <option value="high">High</option>
                    <option value="critical">Critical</option>
                </select>
            </div>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Assigned To</label>
                <input type="text" name="assigned_to" class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white placeholder-gray-400 focus:outline-none focus:border-[#00A8E8]">
            </div>
            <div>
                <label class="block text-sm text-[#0F172A] mb-2">Due Date</label>
                <input type="date" name="due_date" required class="w-full bg-[#0F172A] border border-[#CBD5E1] rounded-lg px-4 py-3 text-white focus:outline-none focus:border-[#00A8E8]">
            </div>
        </div>
        
        <div>
            <label class="block text-sm text-[#0F172A] mb-2">Attach Spare Parts</label>
            <p class="text-xs text-[#7D858E] mb-2">Parts will be auto-deducted from inventory.</p>
            <div class="space-y-2">
                @foreach ($spareParts as $part)
                <div class="flex items-start gap-3">
                    <input type="checkbox" name="selected_parts[{{ $part->id }}]" value="{{ $part->stock_quantity }}" class="w-4 h-4 rounded bg-[#0F172A] border-[#CBD5E1] cursor-pointer peer">
                    <div class="flex-1">
                        <p class="font-medium text-[#E2E8F0]">{{ $part->name }}</p>
                        <p class="text-xs text-[#7D858E]">Stock: {{ $part->stock_quantity }} / Min: {{ $part->min_stock_level }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        <button type="submit" class="w-full bg-[#00A8E8] hover:bg-[#0096D6] text-white font-medium px-6 py-3 rounded-lg transition-colors">
            <i class="ti-plus mr-2 align-middle"></i> Create Work Order
        </button>
    </form>
</div>
@endsection