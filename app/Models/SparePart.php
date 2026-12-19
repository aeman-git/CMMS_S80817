<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    use HasFactory;

    protected $fillable = [
        'part_number',
        'name',
        'category',
        'location_bin',
        'stock_quantity',
        'min_stock_level',
        'unit_cost',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'min_stock_level' => 'integer',
        'unit_cost' => 'decimal:2',
    ];

    /**
     * Check if stock is at or below minimum level.
     */
    public function getIsLowStockAttribute()
    {
        return $this->stock_quantity <= $this->min_stock_level;
    }

    /**
     * Get the restock quantity needed.
     */
    public function getRestockQuantityAttribute()
    {
        return $this->min_stock_level - $this->stock_quantity;
    }

    /**
     * Get the replenishment urgency.
     */
    public function getUrgencyAttribute()
    {
        if ($this->stock_quantity <= 0) {
            return 'Critical';
        }
        if ($this->stock_quantity <= $this->min_stock_level / 2) {
            return 'High';
        }
        if ($this->stock_quantity <= $this->min_stock_level) {
            return 'Medium';
        }
        return 'Normal';
    }
}