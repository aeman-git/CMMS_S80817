<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkOrderPart extends Model
{
    use HasFactory;

    protected $fillable = [
        'work_order_id',
        'spare_part_id',
        'quantity_used',
    ];

    /**
     * Get the work order.
     */
    public function workOrder()
    {
        return $this->belongsTo(WorkOrder::class);
    }

    /**
     * Get the spare part.
     */
    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}