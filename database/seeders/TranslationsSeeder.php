<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TranslationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // $filePath = storage_path('ltm_translations_202406131300.json');
        // if(file_exists($filePath)) {
        //     $fileContents = file_get_contents($filePath);
        //     $translations = json_decode($fileContents, true);

        //     foreach ($translations as $translation) {
        //         DB::table('ltm_translations')->insert($translation);
        //     }

        // }
        DB::table('ltm_translations')
            ->updateOrInsert(
                ['key' => 'delivery_drop_point_address', 'locale' => 'ru', 'group' => 'frontend'],
                ['value' => 'Адрес пункта доставки']
            );

        DB::table('ltm_translations')
            ->updateOrInsert(
                ['key' => 'pickup_drop_point_address', 'locale' => 'ru', 'group' => 'frontend'],
                ['value' => 'Адрес пункта самовывоза']
            );

        DB::table('ltm_translations')
            ->updateOrInsert(
                ['key' => 'pickup_select_city', 'locale' => 'ru', 'group' => 'frontend'],
                ['value' => 'Выберите город для самовывоза']
            );
        
        DB::table('ltm_translations')
            ->updateOrInsert(
                ['key' => 'refresh', 'locale' => 'ru', 'group' => 'frontend'],
                ['value' => 'Обновить']
            );
    }
}
