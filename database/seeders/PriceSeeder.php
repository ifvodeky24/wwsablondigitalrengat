<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('prices')->insert([
            [
                'size' => 'A5 (10 x 15 cm)',
                'price' => 75000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'size' => 'A4 (21 x 29 cm)',
                'price' => 85000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'size' => 'A3 (29 x 42 cm)',
                'price' => 110000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

