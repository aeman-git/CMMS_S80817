<?php

use App\Models\SparePart;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

SparePart::factory->define(function (Factory $f) {
    $categories = ['Engine', 'Electrical', 'Deck', 'Safety', 'HVAC', 'Filter', 'Pump', 'Generator'];

    return [
        'part_number' => 'SP-'.strtoupper(Str::random(3)),
        'name' => fake->words(1, true),
        'category' => $f->randomElement($categories),
        'location_bin' => 'Bin-'.strtoupper(Str::random(2)).'-'.rand(1, 99),
        'stock_quantity' => $f->numberBetween(0, 20),
        'min_stock_level' => $f->numberBetween(3, 10),
        'unit_cost' => $f->randomNumber(50, 500) + $f->randomNumber(0, 99) / 100,
    ];
});