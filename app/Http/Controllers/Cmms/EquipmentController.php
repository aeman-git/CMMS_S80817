<?php

namespace App\Http\Controllers\Cmms;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Vessel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::with('vessel')->latest()->paginate(15);
        return view('cmms.equipment.index', compact('equipment'));
    }

    public function create()
    {
        $vessels = Vessel::active()->pluck('name', 'id');
        return view('cmms.equipment.create', compact('vessels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:255', Rule::unique('equipment')],
            'category' => 'required|string|max:100',
            'manufacturer' => 'required|string|max:100',
            'serial_number' => ['required', 'string', 'max:255', Rule::unique('equipment')],
            'running_hours' => 'required|numeric|min:0',
            'next_service_hours' => 'required|numeric|min:0',
            'status' => 'required|in:operational,out_of_service,maintenance,retired',
        ]);

        Equipment::create($validated);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment created successfully.');
    }

    public function show(Equipment $equipment)
    {
        return view('cmms.equipment.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $vessels = Vessel::active()->pluck('name', 'id');
        return view('cmms.equipment.edit', compact('equipment', 'vessels'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'name' => 'required|string|max:255',
            'code' => ['required', 'string', 'max:255', Rule::unique('equipment')->ignore($equipment->id)],
            'category' => 'required|string|max:100',
            'manufacturer' => 'required|string|max:100',
            'serial_number' => ['required', 'string', 'max:255', Rule::unique('equipment')->ignore($equipment->id)],
            'running_hours' => 'required|numeric|min:0',
            'next_service_hours' => 'required|numeric|min:0',
            'status' => 'required|in:operational,out_of_service,maintenance,retired',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment updated successfully.');
    }

    public function destroy(Equipment $equipment)
    {
        $equipment->delete();

        return redirect()->route('equipment.index')
            ->with('success', 'Equipment deleted successfully.');
    }
}