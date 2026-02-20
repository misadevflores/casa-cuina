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
        Schema::create('brunches', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Identificador amigable (B-X42)
            $table->string('name');
            $table->string('phone', 20);
            $table->integer('amount');
            $table->string('service_type'); 
            $table->date('date_branch');
            $table->time('start_time');
            $table->time('end_time')->nullable();
            $table->decimal('price', 10, 2)->nullable()->default(0);
            $table->string('note')->nullable();
            
            // ESTADOS SIMPLIFICADOS
            // pending: inicio / esperando número de adultos
            // waiting_payment: ya tiene el QR, falta el comprobante
            // paid: envió el comprobante (esperando que el admin vea el banco)
            // confirmed: el administrador validó el dinero y cerró la reserva
            $table->string('voucher_path')->nullable();
            $table->enum('status', ['pending', 'waiting_payment', 'paid', 'confirmed','cancelled'])
                ->default('pending');
           
            $table->json('whatsapp_text')->nullable();
            $table->integer('adults')->nullable();
            $table->integer('children')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brunches');
    }
};
