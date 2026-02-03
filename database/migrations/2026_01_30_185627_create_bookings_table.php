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
        Schema::create('bookings', function (Blueprint $table) {
           $table->id();
            $table->integer('guest_count'); // cantidad
            $table->date('booking_date');   // Fecha
            $table->time('booking_time');   // Hora
            $table->string('customer_name'); // Nombre
            $table->string('phone_number');  // celular
            $table->text('notes')->nullable(); // Nota
            $table->enum('status', ['pendiente', 'confirmado', 'cancelado'])->default('pendiente');
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
