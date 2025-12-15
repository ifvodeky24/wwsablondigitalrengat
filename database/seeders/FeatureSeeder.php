<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeatureSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('features')->insert([
            [
                'title' => 'Kualitas Premium',
                'description' => 'Sablon tajam, warna awet dan bahan nyaman.',
            ],
            [
                'title' => 'Harga Terjangkau',
                'description' => 'Harga bersaing untuk satuan maupun grosir.',
            ],
            [
                'title' => 'Produksi Cepat',
                'description' => 'Proses cepat tanpa mengurangi kualitas.',
            ],
        ]);
    }
}
