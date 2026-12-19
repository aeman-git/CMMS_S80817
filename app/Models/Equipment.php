<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'vessel_id',
        'name',
        'code',
        'category',
        'manufacturer',
        'serial_number',
        'running_hours',
        'next_service_hours',
        'status',
    ];

    protected $casts = [
        'running_hours' => 'decimal:2',
        'next_service_hours' => 'decimal:2',
    ];

    /**
     * Get the vessel the equipment belongs to.
     */
    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }

    /**
     * Get the work orders for the equipment.
     */
    public function workOrders()
    {
        return $this->hasMany(WorkOrder::class);
    }

    /**
     * Get the latest work order for the equipment.
     */
    public function latestWorkOrder()
    {
        return $this->hasMany(WorkOrder::class)->latest()->first();
    }

    /**
     * Get pending work orders.
     */
    public function pendingWorkOrders()
    {
        return $this->hasMany(WorkOrder::class)->where('status', 'open');
    }

    /**
     * Get overdue work orders.
     */
    public function overdueWorkOrders()
    {
        return $this->hasMany(WorkOrder::class)
            ->where('status', '!=', 'completed')
            ->where('due_date', '<', now());
    }
}