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
        Schema::table('custom_links_casa_cuina', function (Blueprint $table) {
            $table->dropColumn('variant');
            $table->enum('variant', ['black', 'light', 'gradient'])->default('light');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_links_casa_cuina', function (Blueprint $table) {
            $table->dropColumn('variant');
            $table->enum('variant', ['black', 'light'])->default('light');
        });
    }
};
