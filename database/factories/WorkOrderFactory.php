<?php

use App\Models\WorkOrder;
use App\Models\Vessel;
use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

WorkOrder::factory->define(function (Factory $f) {
    $types = ['preventive', 'corrective', 'dry_dock'];
    $priorities = ['low', 'medium', 'high', 'critical'];
    $statuses = ['open', 'in_progress', 'pending_parts', 'completed'];

    return [
        'wo_number' => 'WO-'.strtoupper(Str::random(6)),
        'vessel_id' => Vessel::inRandomOrder()->first()->id,
        'equipment_id' => Equipment::inRandomOrder()->first()->id ?? 1,
        'title' => fake->sentence(4, true),
        'description' => fake->paragraph(2, true),
        'type' => $f->randomElement($types),
        'priority' => $f->randomElement($priorities),
        'status' => $f->randomElement($statuses),
        'assigned_to' => fake->name,
        'due_date' => $f->dateTimeBetween('now', '+90 days')->format('Y-m-d'),
    ];
});