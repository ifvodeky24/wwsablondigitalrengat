<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            FeatureSeeder::class,
            GallerySeeder::class,
            PriceSeeder::class,
            TestimonialSeeder::class,
            ProductSeeder::class,
            ProductColorSeeder::class,
            ProductSizeSeeder::class,
            ProductImageSeeder::class,
            SizeMeasurementTypeSeeder::class,
            ProductSizeMeasurementSeeder::class,
            SettingSeeder::class,
        ]);
    }
}
