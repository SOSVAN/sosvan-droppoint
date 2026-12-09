<?php

namespace App\Services\Translation;

use Illuminate\Support\Facades\DB;

class TranslationService
{

    public function handle(): array
    {
        return $this->getTranslations();
    }

    public function getTranslations(): array
    {
        $data = [];
        $translations = DB::table('ltm_translations')->get();

        foreach ($translations as $translation) {
            $data[$translation->group][$translation->locale][$translation->key] = $translation->value;
        }

        return $data;
    }
}
