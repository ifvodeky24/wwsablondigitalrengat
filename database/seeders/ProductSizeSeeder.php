<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSizeSeeder extends Seeder
{
    public function run(): void
    {
        $colors = DB::table('product_colors')->get();

        foreach ($colors as $color) {
            foreach (['S','M','L','XL'] as $size) {
                DB::table('product_sizes')->insert([
                    'product_color_id' => $color->id,
                    'size' => $size,
                    'stock' => rand(5, 50),
                    'price' => 75000,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

