<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('gallery')->insert([
            [
                'url' => '/images/galeri1.jpg',
                'video_url' => 'dQw4w9WgXcQ', // YouTube ID
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'url' => '/images/galeri2.jpg',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'url' => '/images/galeri3.jpg',
                'video_url' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
