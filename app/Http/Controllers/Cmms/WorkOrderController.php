<?php

namespace App\Http\Controllers\Cmms;

use App\Http\Controllers\Controller;
use App\Models\WorkOrder;
use App\Models\Equipment;
use App\Models\SparePart;
use App\Models\WorkOrderPart;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkOrderController extends Controller
{
    public function index()
    {
        $statusFilter = request('status') ?? 'open';
        $priorityFilter = request('priority') ?? '';
        $typeFilter = request('type') ?? '';

        $workOrders = WorkOrder::with(['vessel', 'equipment'])
            ->when($statusFilter, function ($query) use ($statusFilter) {
                return $query->where('status', $statusFilter);
            })
            ->when($priorityFilter, function ($query) use ($priorityFilter) {
                return $query->where('priority', $priorityFilter);
            })
            ->when($typeFilter, function ($query) use ($typeFilter) {
                return $query->where('type', $typeFilter);
            })
            ->latest('due_date')
            ->paginate(15);

        $statuses = ['open', 'in_progress', 'pending_parts', 'completed'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $types = ['preventive', 'corrective', 'dry_dock'];

        return view('cmms.work-orders.index', compact(
            'workOrders', 'statusFilter', 'priorityFilter', 'typeFilter',
            'statuses', 'priorities', 'types'
        ));
    }

    public function create()
    {
        $vessels = Vessel::active()->pluck('name', 'id');
        $equipment = Equipment::where('status', 'operational')->pluck('name', 'id');
        $spareParts = SparePart::where('stock_quantity', '>', 0)->get();
        $statuses = ['open', 'in_progress', 'pending_parts', 'completed'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $types = ['preventive', 'corrective', 'dry_dock'];

        return view('cmms.work-orders.create', compact(
            'vessels', 'equipment', 'spareParts',
            'statuses', 'priorities', 'types'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'equipment_id' => 'required|exists:equipment,id',
            'wo_number' => ['required', 'string', 'max:50', Rule::unique('work_orders')],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:preventive,corrective,dry_dock',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:open,in_progress,pending_parts,completed',
            'assigned_to' => 'nullable|string|max:100',
            'due_date' => 'required|date',
        ]);

        $workOrder = WorkOrder::create($validated);

        // Auto-deduct spare parts if attached
        if ($request->has('selected_parts')) {
            foreach ($request->selected_parts as $partId => $quantity) {
                $part = SparePart::find($partId);
                if ($part && $part->stock_quantity >= $quantity) {
                    $part->decrement('stock_quantity', $quantity);
                    WorkOrderPart::create([
                        'work_order_id' => $workOrder->id,
                        'spare_part_id' => $partId,
                        'quantity_used' => $quantity,
                    ]);
                }
            }
        }

        return redirect()->route('work-orders.index')
            ->with('success', 'Work order created successfully.');
    }

    public function show(WorkOrder $workOrder)
    {
        $workOrder->load(['vessel', 'equipment', 'parts.sparePart']);
        return view('cmms.work-orders.show', compact('workOrder'));
    }

    public function edit(WorkOrder $workOrder)
    {
        $vessels = Vessel::active()->pluck('name', 'id');
        $equipment = Equipment::where('status', 'operational')->pluck('name', 'id');
        $spareParts = SparePart::all();
        $selectedParts = $workOrder->parts->pluck('spare_part_id')->toArray();
        $statuses = ['open', 'in_progress', 'pending_parts', 'completed'];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $types = ['preventive', 'corrective', 'dry_dock'];

        return view('cmms.work-orders.edit', compact(
            'workOrder', 'vessels', 'equipment', 'spareParts',
            'selectedParts', 'statuses', 'priorities', 'types'
        ));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $validated = $request->validate([
            'vessel_id' => 'required|exists:vessels,id',
            'equipment_id' => 'required|exists:equipment,id',
            'wo_number' => ['required', 'string', 'max:50', Rule::unique('work_orders')->ignore($workOrder->id)],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:preventive,corrective,dry_dock',
            'priority' => 'required|in:low,medium,high,critical',
            'status' => 'required|in:open,in_progress,pending_parts,completed',
            'assigned_to' => 'nullable|string|max:100',
            'due_date' => 'required|date',
        ]);

        $workOrder->update($validated);

        // Handle spare part auto-deduction/update
        if ($request->has('selected_parts')) {
            // Remove existing part associations
            $workOrder->parts()->delete();

            // Add new associations
            foreach ($request->selected_parts as $partId => $quantity) {
                $part = SparePart::find($partId);
                if ($part && $part->stock_quantity >= $quantity) {
                    $part->decrement('stock_quantity', $quantity);
                    WorkOrderPart::create([
                        'work_order_id' => $workOrder->id,
                        'spare_part_id' => $partId,
                        'quantity_used' => $quantity,
                    ]);
                }
            }
        }

        return redirect()->route('work-orders.index')
            ->with('success', 'Work order updated successfully.');
    }

    public function complete(WorkOrder $workOrder)
    {
        // Return parts to inventory when completing
        $workOrder->parts()->each(function ($woPart) {
            $part = $woPart->sparePart;
            if ($part) {
                $part->increment('stock_quantity', $woPart->quantity_used);
            }
        });

        $workOrder->status = 'completed';
        $workOrder->save();

        return redirect()->route('work-orders.index')
            ->with('success', 'Work order marked as completed.');
    }

    public function parts(WorkOrder $workOrder)
    {
        $workOrder->load('parts.sparePart');
        return view('cmms.work-orders._parts-form', compact('workOrder'));
    }
}