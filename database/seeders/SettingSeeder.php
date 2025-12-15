<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('settings')->insert([
            [
                'key' => 'heroImage',
                'value' => '/images/hero.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'heroTitle',
                'value' => 'Jasa Sablon Kaos Profesional',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'heroSubtitle',
                'value' => 'Kaos custom kualitas premium, cepat & terpercaya',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'whatsapp',
                'value' => '6281293177984',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'ctaTitle',
                'value' => 'Hubungi Kami Sekarang',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'ctaSubtitle',
                'value' => 'Respon cepat & siap melayani pesanan Anda',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'key' => 'heroLogo',
                'value' => 'images/logo-ww-sablon.png',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
}
