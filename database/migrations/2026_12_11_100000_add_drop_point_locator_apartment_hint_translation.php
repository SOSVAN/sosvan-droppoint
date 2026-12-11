<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $translations = [
            ['locale' => 'lt', 'key' => 'dp_loc_apartment_next', 'value' => 'Buto numerį įrašysite kitame žingsnyje.'],
            ['locale' => 'en', 'key' => 'dp_loc_apartment_next', 'value' => 'You will enter the apartment number in the next step.'],
            ['locale' => 'ru', 'key' => 'dp_loc_apartment_next', 'value' => 'Номер квартиры укажете на следующем шаге.'],
        ];

        foreach ($translations as $translation) {
            $query = DB::table('ltm_translations')->where([
                'locale' => $translation['locale'],
                'group' => 'frontend',
                'key' => $translation['key'],
            ]);

            if ($query->exists()) {
                $query->update([
                    'status' => 1,
                    'value' => $translation['value'],
                    'updated_at' => $now,
                ]);

                continue;
            }

            DB::table('ltm_translations')->insert([
                'locale' => $translation['locale'],
                'group' => 'frontend',
                'key' => $translation['key'],
                'status' => 1,
                'value' => $translation['value'],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table('ltm_translations')
            ->where('group', 'frontend')
            ->where('key', 'dp_loc_apartment_next')
            ->delete();
    }
};
