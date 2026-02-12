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
        Schema::create('buffet_services_api', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // Ejemplo: 'Desayuno', 'Almuerzo'
            
            // Horarios
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            
            // Cantidades
            $table->integer('starting_quantity')->nullable();
            $table->integer('ending_quantity')->nullable();
            
            // Estados Lógicos
            $table->boolean('exception_status')->default(false)->nullable();
            $table->boolean('is_active')->default(true); // Activo o "Eliminado"
            $table->timestamps(); // Crea created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('buffet_services_api');
    }
};