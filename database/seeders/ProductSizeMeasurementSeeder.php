<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSizeMeasurementSeeder extends Seeder
{
    public function run(): void
    {
        $sizes = DB::table('product_sizes')
            ->join('product_colors', 'product_sizes.product_color_id', '=', 'product_colors.id')
            ->join('products', 'product_colors.product_id', '=', 'products.id')
            ->select(
                'product_sizes.id as size_id',
                'products.category'
            )
            ->get();

        $types = DB::table('size_measurement_types')->get();

        foreach ($sizes as $size) {
            foreach ($types as $type) {

                if ($type->category !== $size->category) continue;

                DB::table('product_size_measurements')->insert([
                    'product_size_id' => $size->size_id,
                    'measurement_type_id' => $type->id,
                    'value' => rand(60, 80),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}

