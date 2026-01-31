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
        Schema::create('custom_links_casa_cuina', function (Blueprint $table) {
           $table->id();
            $table->string('title');
            $table->string('icon')->nullable();
            $table->string('url')->default('#');
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->boolean('type')->default(true);
            $table->enum('variant', ['black', 'light'])->default('light');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('custom_links_casa_cuina');
    }
};
