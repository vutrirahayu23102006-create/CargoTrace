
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

            // Customer pemilik pengiriman
            $table->foreignId('customer_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Operator yang membuat pengiriman
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Perusahaan pengiriman
            $table->foreignId('carrier_id')
                ->constrained('carriers')
                ->restrictOnDelete();

            // Lokasi asal dan tujuan
            $table->foreignId('origin_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->foreignId('destination_location_id')
                ->constrained('locations')
                ->restrictOnDelete();

            $table->string('cargo_type');
            $table->decimal('total_weight_kg', 12, 2)->nullable();
            $table->decimal('total_volume_m3', 12, 3)->nullable();

            $table->string('status')->default('CREATED');

            $table->dateTime('expected_departure_at');
            $table->dateTime('expected_arrival_at');
            $table->dateTime('estimated_arrival_at')->nullable();
            $table->dateTime('actual_delivered_at')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('expected_arrival_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
