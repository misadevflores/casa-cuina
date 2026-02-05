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
        Schema::create('events', function (Blueprint $table) {
           $table->id();
            $table->string('nombre')->nullable();
            $table->string('celular', 10)->nullable();
            $table->integer('cantidad')->nullable();
            $table->string('evento')->nullable();
            $table->date('fecha')->nullable();
            $table->text('check_list')->nullable();
            $table->integer('cantidad_guests')->nullable();
            $table->time('incio_time')->nullable(); // Corregido según tu SQL
            $table->time('end_time')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
