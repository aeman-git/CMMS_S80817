<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('equipment', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vessel_id');
            $table->string('name');
            $table->string('code')->unique();
            $table->string('category');
            $table->string('manufacturer');
            $table->string('serial_number')->unique();
            $table->decimal('running_hours', 10, 2)->default(0);
            $table->decimal('next_service_hours', 10, 2);
            $table->enum('status', ['operational', 'out_of_service', 'maintenance', 'retired']);
            $table->timestamps();

            $table->foreign('vessel_id')->references('id')->on('vessels')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment');
    }
};