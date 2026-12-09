<?php

namespace App\Filament\Resources\FaqItemResource\Pages;

use App\Filament\Resources\FaqItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaqItem extends CreateRecord
{
    protected static string $resource = FaqItemResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Jei EN ir RU nėra užpildyti, nukopijuojame iš LT
        if (empty($data['name']['en'])) {
            $data['name']['en'] = $data['name']['lt'];
        }
        if (empty($data['name']['ru'])) {
            $data['name']['ru'] = $data['name']['lt'];
        }

        if (empty($data['description']['en'])) {
            $data['description']['en'] = $data['description']['lt'];
        }
        if (empty($data['description']['ru'])) {
            $data['description']['ru'] = $data['description']['lt'];
        }

        return $data;
    }
} 