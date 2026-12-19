<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('vessels', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('imo_number')->unique();
            $table->enum('vessel_type', ['tugboat', 'osv', 'barge', 'cargo', 'tanker', 'passenger', 'other']);
            $table->string('flag');
            $table->enum('status', ['active', 'dry_dock', 'maintenance']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vessels');
    }
};