<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PricingSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('pricing_settings')->insert([
            'brochure_image' => 'uploads/brosur/brosur-harga-dtf.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
