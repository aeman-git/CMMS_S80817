<?php

namespace App\Http\Controllers\Cmms;

use App\Http\Controllers\Controller;
use App\Models\Vessel;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class VesselController extends Controller
{
    public function index()
    {
        $vessels = Vessel::withCount('equipment')->latest()->paginate(10);
        return view('cmms.vessels.index', compact('vessels'));
    }

    public function create()
    {
        return view('cmms.vessels.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'imo_number' => 'required|string|max:255|unique:vessels',
            'vessel_type' => 'required|in:tugboat,osv,barge,cargo,tanker,passenger,other',
            'flag' => 'required|string|max:100',
            'status' => 'required|in:active,dry_dock,maintenance',
        ]);

        Vessel::create($validated);

        return redirect()->route('vessels.index')
            ->with('success', 'Vessel created successfully.');
    }

    public function show(Vessel $vessel)
    {
        $equipment = $vessel->equipment()->latest()->paginate(10);
        return view('cmms.vessels.show', compact('vessel', 'equipment'));
    }

    public function edit(Vessel $vessel)
    {
        return view('cmms.vessels.edit', compact('vessel'));
    }

    public function update(Request $request, Vessel $vessel)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'imo_number' => ['required', 'string', 'max:255', Rule::unique('vessels')->ignore($vessel->id)],
            'vessel_type' => 'required|in:tugboat,osv,barge,cargo,tanker,passenger,other',
            'flag' => 'required|string|max:100',
            'status' => 'required|in:active,dry_dock,maintenance',
        ]);

        $vessel->update($validated);

        return redirect()->route('vessels.index')
            ->with('success', 'Vessel updated successfully.');
    }

    public function destroy(Vessel $vessel)
    {
        $vessel->delete();

        return redirect()->route('vessels.index')
            ->with('success', 'Vessel deleted successfully.');
    }
}