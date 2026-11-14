<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->string('shipment_number')->unique();
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('carrier_id')->constrained('carriers')->onDelete('restrict');
            $table->foreignId('origin_id')->constrained('locations')->onDelete('restrict');
            $table->foreignId('destination_id')->constrained('locations')->onDelete('restrict');
            $table->string('current_status')->default('CREATED');
            $table->string('cargo_type')->nullable(); // GENERAL, BULK, CONTAINER, PERISHABLE, HAZARDOUS
            $table->decimal('weight_kg', 12, 2)->nullable();
            $table->decimal('volume_cbm', 10, 3)->nullable();
            $table->dateTime('expected_departure')->nullable();
            $table->dateTime('expected_arrival')->nullable();
            $table->dateTime('estimated_arrival')->nullable();
            $table->dateTime('actual_departure')->nullable();
            $table->dateTime('actual_arrival')->nullable();
            $table->boolean('is_delayed')->default(false);
            $table->decimal('delay_hours', 8, 2)->nullable();
            $table->string('delay_severity')->nullable(); // LOW, MEDIUM, HIGH
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('current_status');
            $table->index('customer_id');
            $table->index('carrier_id');
            $table->index('is_delayed');
            $table->index('expected_arrival');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
