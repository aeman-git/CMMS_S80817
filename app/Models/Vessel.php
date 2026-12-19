<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vessel extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'imo_number',
        'vessel_type',
        'flag',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    /**
     * Get the equipment for the vessel.
     */
    public function equipment()
    {
        return $this->hasMany(Equipment::class);
    }

    /**
     * Get the scope for active vessels.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get vessels in dry dock.
     */
    public function scopeInDryDock($query)
    {
        return $query->where('status', 'dry_dock');
    }

    /**
     * Get vessels under maintenance.
     */
    public function scopeInMaintenance($query)
    {
        return $query->where('status', 'maintenance');
    }
}