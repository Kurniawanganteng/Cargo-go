<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tracking_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->onDelete('cascade');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');
            $table->string('status'); // The shipment status at this event
            $table->foreignId('location_id')->nullable()->constrained('locations')->onDelete('set null');
            $table->string('custom_location_name')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('description')->nullable();
            $table->dateTime('occurred_at');
            $table->timestamps();

            $table->index(['shipment_id', 'occurred_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tracking_events');
    }
};
