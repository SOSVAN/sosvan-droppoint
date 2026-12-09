<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $translations = [
            ['locale' => 'lt', 'key' => 'apartment', 'value' => 'Buto numeris'],
            ['locale' => 'lt', 'key' => 'enter_apartment', 'value' => 'Įveskite buto numerį'],
            ['locale' => 'en', 'key' => 'apartment', 'value' => 'Apartment number'],
            ['locale' => 'en', 'key' => 'enter_apartment', 'value' => 'Enter apartment number'],
            ['locale' => 'ru', 'key' => 'apartment', 'value' => 'Номер квартиры'],
            ['locale' => 'ru', 'key' => 'enter_apartment', 'value' => 'Введите номер квартиры'],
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
            ->whereIn('key', ['apartment', 'enter_apartment'])
            ->delete();
    }
};
