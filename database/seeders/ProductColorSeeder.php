<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductColorSeeder extends Seeder
{
    public function run(): void
    {
        $products = DB::table('products')->get();

        foreach ($products as $product) {
            DB::table('product_colors')->insert([
                [
                    'product_id' => $product->id,
                    'color' => 'Putih',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'product_id' => $product->id,
                    'color' => 'Hitam',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}

