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
        Schema::create('size_measurement_types', function (Blueprint $table) {
            $table->id();
            $table->string('category'); // baju / celana
            $table->string('name');     // Lingkar Dada dll
            $table->string('unit')->default('cm');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('size_measurement_types');
    }
};
