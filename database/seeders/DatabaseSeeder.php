<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // TranslationsSeeder::class,
            //RolesSeeder::class,
            FaqSeeder::class,
            PricingSeeder::class,
            CityCodesSeeder::class,
            // CitySeeder::class,
            // UserSeeder::class,
            // DeliveryTypeSeeder::class,
            // PermissionsAndPoliciesSeeder::class,
        ]);
    }
}
