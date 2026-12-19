<?php

namespace App\Http\Controllers\Cmms;

use App\Http\Controllers\Controller;
use App\Models\Vessel;
use App\Models\Equipment;
use App\Models\WorkOrder;
use App\Models\SparePart;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // KPI Cards
        $activeVessels = Vessel::active()->count();
        $openWorkOrders = WorkOrder::where('status', 'open')->count();
        $overdueWorkOrders = WorkOrder::where('status', '!=', 'completed')
            ->where('due_date', '<', now())
            ->count();
        $lowStockParts = SparePart::where('stock_quantity', '<=', 'min_stock_level')->count();

        // Critical work orders (high/critical priority, not completed)
        $criticalWorkOrders = WorkOrder::whereIn('priority', ['high', 'critical'])
            ->where('status', '!=', 'completed')
            ->latest('due_date')
            ->take(5)
            ->get();

        return view('cmms.dashboard', [
            'activeVessels' => $activeVessels,
            'openWorkOrders' => $openWorkOrders,
            'overdueWorkOrders' => $overdueWorkOrders,
            'lowStockParts' => $lowStockParts,
            'criticalWorkOrders' => $criticalWorkOrders,
        ]);
    }
}