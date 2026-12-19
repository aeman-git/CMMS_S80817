<?php

use App\Models\WorkOrderPart;
use App\Models\WorkOrder;
use App\Models\SparePart;
use Illuminate\Database\Eloquent\Factory;
use Illuminate\Support\Str;

WorkOrderPart::factory->define(function (Factory $f) {
    return [
        'work_order_id' => WorkOrder::inRandomOrder()->first()->id,
        'spare_part_id' => SparePart::inRandomOrder()->first()->id,
        'quantity_used' => $f->numberBetween(1, 10),
    ];
});