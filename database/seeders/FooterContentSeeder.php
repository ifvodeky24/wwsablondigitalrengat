<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FooterContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('footer_contents')->insert([
            'brand_name' => 'WW Sablon Digital',
            'description' => 'Jasa sablon kaos profesional dan custom — kualitas premium harga bersahabat.',
            'latitude' => -0.3255,   // contoh latitude
            'longitude' => 101.4567, // contoh longitude
            'hours' => 'Senin – Minggu, 08:00 – 20:00 WIB',
            'location' => 'Rengat, Indragiri Hulu, Riau — Indonesia',
            'whatsapp' => '6281293177984',
            'instagram' => 'wwsablondigital',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
