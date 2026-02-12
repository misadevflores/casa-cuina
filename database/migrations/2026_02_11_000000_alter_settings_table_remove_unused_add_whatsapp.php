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
        Schema::table('settings', function (Blueprint $table) {
            // Remove unnecessary fields
            $table->dropColumn([
                'timezone',
                'currency',
                'language',
                'max_reservations_per_day',
                'min_advance_hours',
                'max_advance_days',
                'reservation_duration',
                'email_notifications',
                'sms_notifications',
                'notification_email',
                'maintenance_mode',
                'maintenance_message'
            ]);

            // Add new WhatsApp service fields
            $table->string('qr_code', 255)->nullable()->comment('Path to QR code image');
            $table->date('qr_expiration_date')->nullable()->comment('QR code expiration date');
            $table->string('api_url', 255)->nullable()->comment('WhatsApp API URL (Evolution API)');
            $table->string('api_token', 255)->nullable()->comment('API token for authentication');
            $table->string('instance_name', 100)->nullable()->comment('WhatsApp instance name');

            // Add customizable message fields for WhatsApp
            $table->text('message_reserva_cliente')->nullable()->comment('Customizable message for client reservations');
            $table->text('message_evento_cliente')->nullable()->comment('Customizable message for client events');
            $table->text('message_brunch_cliente')->nullable()->comment('Customizable message for brunch clients');

            // Add pricing for brunch
            $table->decimal('precio_adulto', 8, 2)->default(125.00)->comment('Price for adult bracelet');
            $table->decimal('precio_nino', 8, 2)->default(80.00)->comment('Price for child bracelet');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Add back removed columns
            $table->string('timezone', 50)->default('America/Santiago')->comment('Zona horaria');
            $table->string('currency', 10)->default('CLP')->comment('Moneda');
            $table->string('language', 10)->default('es')->comment('Idioma');
            $table->integer('max_reservations_per_day')->default(50)->comment('Máximo de reservas por día');
            $table->integer('min_advance_hours')->default(1)->comment('Horas mínimas de anticipación');
            $table->integer('max_advance_days')->default(30)->comment('Días máximos de anticipación');
            $table->integer('reservation_duration')->default(90)->comment('Duración de reserva en minutos');
            $table->boolean('email_notifications')->default(true)->comment('Notificaciones por email');
            $table->boolean('sms_notifications')->default(false)->comment('Notificaciones por SMS');
            $table->string('notification_email', 100)->nullable()->comment('Email para notificaciones');
            $table->boolean('maintenance_mode')->default(false)->comment('Modo mantenimiento');
            $table->text('maintenance_message')->nullable()->comment('Mensaje de mantenimiento');

            // Remove added columns
            $table->dropColumn([
                'qr_code',
                'qr_expiration_date',
                'api_url',
                'api_token',
                'instance_name',
                'message_reserva_cliente',
                'message_evento_cliente',
                'message_brunch_cliente',
                'precio_adulto',
                'precio_nino'
            ]);
        });
    }
};
