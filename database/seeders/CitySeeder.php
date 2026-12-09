<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        City::create(['name' => 'Klaipeda']);
        City::create(['name' => 'Kaunas']);
        City::create(['name' => 'Vilnius']);
        City::create(['name' => 'Palanga']);
        City::create(['name' => 'Jonava']);
        City::create(['name' => 'Kupškis']);
        City::create(['name' => 'Elektrėnai']);
        City::create(['name' => 'Kretinga']);
        City::create(['name' => 'Šilalė']);
        City::create(['name' => 'Telšiai']);
        City::create(['name' => 'Plungė']);
        City::create(['name' => 'Kretingalė']);
        City::create(['name' => 'Dainava']);
        City::create(['name' => 'Panevėžys']);
        City::create(['name' => 'Šiauliai']);
        City::create(['name' => 'Vilkaviškis']);
    }
}
