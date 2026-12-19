<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'wo_number',
        'vessel_id',
        'equipment_id',
        'title',
        'description',
        'type',
        'priority',
        'status',
        'assigned_to',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * Get the vessel the work order is for.
     */
    public function vessel()
    {
        return $this->belongsTo(Vessel::class);
    }

    /**
     * Get the equipment the work order is for.
     */
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    /**
     * Get the work order type label.
     */
    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'preventive' => 'Preventive',
            'corrective' => 'Corrective',
            'dry_dock' => 'Dry Dock',
        };
    }

    /**
     * Get the priority label.
     */
    public function getPriorityLabelAttribute()
    {
        return match($this->priority) {
            'low' => 'Low',
            'medium' => 'Medium',
            'high' => 'High',
            'critical' => 'Critical',
        };
    }

    /**
     * Get the status label.
     */
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'open' => 'Open',
            'in_progress' => 'In Progress',
            'pending_parts' => 'Pending Parts',
            'completed' => 'Completed',
        };
    }

    /**
     * Get the work order type color class.
     */
    public function getTypeColorAttribute()
    {
        return match($this->type) {
            'preventive' => 'bg-green-100 text-green-800',
            'corrective' => 'bg-yellow-100 text-yellow-800',
            'dry_dock' => 'bg-blue-100 text-blue-800',
        };
    }

    /**
     * Get the priority color class.
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'bg-green-100 text-green-800',
            'medium' => 'bg-yellow-100 text-yellow-800',
            'high' => 'bg-orange-100 text-orange-800',
            'critical' => 'bg-red-100 text-red-800',
        };
    }

    /**
     * Get the status color class.
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'open' => 'bg-gray-100 text-gray-800',
            'in_progress' => 'bg-blue-100 text-blue-800',
            'pending_parts' => 'bg-orange-100 text-orange-800',
            'completed' => 'bg-green-100 text-green-800',
        };
    }
}