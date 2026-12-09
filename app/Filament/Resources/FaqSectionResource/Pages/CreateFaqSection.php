<?php

namespace App\Filament\Resources\FaqSectionResource\Pages;

use App\Filament\Resources\FaqSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFaqSection extends CreateRecord
{
    protected static string $resource = FaqSectionResource::class;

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

        return $data;
    }
} 