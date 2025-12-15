<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'name' => 'Kaos Polos Premium',
                'category' => 'baju',
                'description' => 'Kaos cotton combed 30s, nyaman dipakai',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Celana Training',
                'category' => 'celana',
                'description' => 'Celana training bahan adem',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

