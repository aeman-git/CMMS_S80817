<?php

use App\Models\Equipment;
use App\Models\Vessel;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

Equipment::factory->define(function (Factory $f) {
    $categories = ['Propulsion', 'Electrical', 'HVAC', 'Deck', 'Safety', 'Navigation', 'Auxiliary', 'Pump'];
    $statuses = ['operational', 'out_of_service', 'maintenance', 'retired'];

    return [
        'vessel_id' => Vessel::inRandomOrder()->first()->id ?? 1,
        'name' => fake->words(2, true),
        'code' => 'EQ-'.strtoupper(Str::random(4)),
        'category' => $f->randomElement($categories),
        'manufacturer' => fake->company,
        'serial_number' => 'SN-'.strtoupper(Str::random(6)),
        'running_hours' => $f->randomNumber(500, 15000),
        'next_service_hours' => $f->randomNumber(500, 10000),
        'status' => $f->randomElement($statuses),
    ];
});