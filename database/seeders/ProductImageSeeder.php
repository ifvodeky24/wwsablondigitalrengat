<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductImageSeeder extends Seeder
{
    public function run(): void
    {
        $colors = DB::table('product_colors')->get();

        foreach ($colors as $color) {
            DB::table('product_images')->insert([
                'product_color_id' => $color->id,
                'image' => '/images/produk-' . strtolower($color->color) . '.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

