<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('testimonials')->insert([
            [
                'name' => 'Andi',
                'content' => 'Hasil sablon sangat bagus dan rapi!',
                'image' => '/images/testimonials/andi.jpg', // bisa disesuaikan
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi',
                'content' => 'Produksi cepat dan admin responsif.',
                'image' => null, // jika tidak ada gambar
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

