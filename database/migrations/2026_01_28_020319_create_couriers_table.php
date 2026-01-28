<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('couriers', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Kode kurir');
            $table->string('name')->comment('Nama kurir');
            $table->string('phone', 20)->comment('Nomor HP');
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('photo')->nullable();

            // Operasional
            $table->tinyInteger('level')->default(1);
            $table->enum('courier_type', ['internal', 'partner'])->default('internal');
            $table->enum('vehicle_type', ['motor', 'car', 'truck'])->nullable();
            $table->string('vehicle_plate')->nullable();
            $table->string('operational_area')->nullable();
            $table->date('joined_at')->nullable();

            // Status
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->enum('availability_status', ['available', 'on_delivery', 'off'])->default('available');
            $table->boolean('is_online')->default(false);

            // Tambahan
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('couriers');
    }
};
