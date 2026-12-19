<?php

use App\Models\Vessel;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

Vessel::factory->define(function (Factory $f) {
    $vesselTypes = ['tugboat', 'osv', 'barge', 'cargo', 'tanker', 'passenger', 'other'];
    $flags = ['Liberia', 'Panama', 'Marshall Islands', 'Bahamas', 'Cyprus', 'Singapore', 'Malta', 'Hong Kong', 'Netherlands', 'Other'];
    $statuses = ['active', 'dry_dock', 'maintenance'];

    return [
        'name' => fake->title,
        'imo_number' => $f->randomNumber(7, true),
        'vessel_type' => $f->randomElement($vesselTypes),
        'flag' => $f->randomElement($flags),
        'status' => $f->randomElement($statuses),
    ];
});