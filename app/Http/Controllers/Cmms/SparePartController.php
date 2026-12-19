<?php

namespace App\Http\Controllers\Cmms;

use App\Http\Controllers\Controller;
use App\Models\SparePart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparePartController extends Controller
{
    public function index()
    {
        $lowStock = request('low_stock') === '1';
        $query = SparePart::query();

        if ($lowStock) {
            $query->where('stock_quantity', '<=', 'min_stock_level');
        }

        $spareParts = $query->latest('updated_at')->paginate(20);

        return view('cmms.spare-parts.index', compact('spareParts', 'lowStock'));
    }

    public function create()
    {
        return view('cmms.spare-parts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'part_number' => ['required', 'string', 'max:50', Rule::unique('spare_parts')],
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'location_bin' => 'required|string|max:50',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'required|integer|min:0',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        SparePart::create($validated);

        return redirect()->route('spare-parts.index')
            ->with('success', 'Spare part created successfully.');
    }

    public function show(SparePart $sparePart)
    {
        return view('cmms.spare-parts.show', compact('sparePart'));
    }

    public function edit(SparePart $sparePart)
    {
        return view('cmms.spare-parts.edit', compact('sparePart'));
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $validated = $request->validate([
            'part_number' => ['required', 'string', 'max:50', Rule::unique('spare_parts')->ignore($sparePart->id)],
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'location_bin' => 'required|string|max:50',
            'stock_quantity' => 'required|integer|min:0',
            'min_stock_level' => 'required|integer|min:0',
            'unit_cost' => 'required|numeric|min:0',
        ]);

        $sparePart->update($validated);

        return redirect()->route('spare-parts.index')
            ->with('success', 'Spare part updated successfully.');
    }

    public function destroy(SparePart $sparePart)
    {
        $sparePart->delete();

        return redirect()->route('spare-parts.index')
            ->with('success', 'Spare part deleted successfully.');
    }

    public function restock(SparePart $sparePart)
    {
        // Add stock to bring it up to min_stock_level
        $addQuantity = $sparePart->min_stock_level - $sparePart->stock_quantity;
        $sparePart->increment('stock_quantity', $addQuantity);

        return redirect()->route('spare-parts.index')
            ->with('success', "Restocked {$addQuantity} units of {$sparePart->name}. Stock now: {$sparePart->stock_quantity}");
    }
}