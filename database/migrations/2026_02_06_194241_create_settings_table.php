<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // ============================================
            // INFORMACIÓN BÁSICA DEL NEGOCIO
            // ============================================
            $table->string('name', 100)->nullable()->comment('Nombre del negocio');
            $table->string('phone', 20)->nullable()->comment('Teléfono principal');
            $table->string('email', 100)->nullable()->comment('Email de contacto');
            $table->text('address')->nullable()->comment('Dirección física');

            // ============================================
            // HORARIOS DE ATENCIÓN
            // ============================================
            $table->time('start_time')->nullable()->comment('Hora de apertura');
            $table->time('end_time')->nullable()->comment('Hora de cierre');
            $table->string('days_open', 100)->nullable()->comment('Días de atención (ej: Lunes a Domingo)');

            // ============================================
            // WHATSAPP - NOTIFICACIONES
            // ============================================
            $table->string('whatsapp_number', 20)->nullable()->comment('Número de WhatsApp para notificaciones');
            $table->boolean('whatsapp_enabled')->default(false)->comment('Activar/desactivar notificaciones WhatsApp');
            $table->text('whatsapp_message')->nullable()->comment('Mensaje predeterminado para WhatsApp');

            // ============================================
            // IMÁGENES Y BRANDING
            // ============================================
            $table->string('logo', 255)->nullable()->comment('Logo del negocio');
            $table->string('favicon', 255)->nullable()->comment('Favicon del sitio');
            $table->string('background_form', 255)->nullable()->comment('Imagen de fondo para formularios');

            // ============================================
            // CONFIGURACIÓN TÉCNICA
            // ============================================
            $table->string('timezone', 50)->default('America/Santiago')->comment('Zona horaria');
            $table->string('currency', 10)->default('CLP')->comment('Moneda (CLP, USD, EUR)');
            $table->string('language', 10)->default('es')->comment('Idioma por defecto');

            // ============================================
            // CONFIGURACIÓN DE RESERVACIONES
            // ============================================
            $table->integer('max_reservations_per_day')->default(50)->comment('Máximo de reservas por día');
            $table->integer('min_advance_hours')->default(1)->comment('Horas mínimas de anticipación');
            $table->integer('max_advance_days')->default(30)->comment('Días máximos de anticipación');
            $table->integer('reservation_duration')->default(90)->comment('Duración de reserva en minutos');

            // ============================================
            // NOTIFICACIONES
            // ============================================
            $table->boolean('email_notifications')->default(true)->comment('Notificaciones por email');
            $table->boolean('sms_notifications')->default(false)->comment('Notificaciones por SMS');
            $table->string('notification_email', 100)->nullable()->comment('Email para recibir notificaciones');

            // ============================================
            // MODO MANTENIMIENTO
            // ============================================
            $table->boolean('maintenance_mode')->default(false)->comment('Activar modo mantenimiento');
            $table->text('maintenance_message')->nullable()->comment('Mensaje personalizado en mantenimiento');

            // ============================================
            // REDES SOCIALES
            // ============================================
            $table->string('facebook_url', 255)->nullable()->comment('URL de Facebook');
            $table->string('instagram_url', 255)->nullable()->comment('URL de Instagram');
            $table->string('twitter_url', 255)->nullable()->comment('URL de Twitter');

            // ============================================
            // GOOGLE MAPS
            // ============================================
            $table->string('google_maps_api_key', 255)->nullable()->comment('API Key de Google Maps');
            $table->decimal('latitude', 10, 8)->nullable()->comment('Latitud del negocio');
            $table->decimal('longitude', 11, 8)->nullable()->comment('Longitud del negocio');

            // ============================================
            // CONFIGURACIÓN FISCAL
            // ============================================
            $table->decimal('tax_percentage', 5, 2)->default(19.00)->comment('Porcentaje de IVA');

            // ============================================
            // TIMESTAMPS
            // ============================================
            $table->timestamps();

            // ============================================
            // RESTRICCIÓN ÚNICA - SOLO UNA FILA
            // ============================================
            // $table->unique(DB::raw('1'), 'single_row_constraint');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};