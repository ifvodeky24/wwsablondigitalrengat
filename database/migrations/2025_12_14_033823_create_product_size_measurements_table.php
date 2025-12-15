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
        Schema::create('product_size_measurements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_size_id')
                ->constrained('product_sizes')
                ->cascadeOnDelete();

            $table->foreignId('measurement_type_id')
                ->constrained('size_measurement_types')
                ->cascadeOnDelete();

            $table->string('value');

            $table->timestamps();

            $table->unique(
                ['product_size_id','measurement_type_id'],
                'psm_size_measurement_unique'
            );
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_size_measurements');
    }
};
