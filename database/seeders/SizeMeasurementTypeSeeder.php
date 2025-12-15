<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SizeMeasurementTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('size_measurement_types')->insert([
            [
                'category' => 'baju',
                'name' => 'Lingkar Dada',
                'unit' => 'cm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'baju',
                'name' => 'Panjang Badan',
                'unit' => 'cm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'celana',
                'name' => 'Lingkar Pinggang',
                'unit' => 'cm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'celana',
                'name' => 'Panjang Celana',
                'unit' => 'cm',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

