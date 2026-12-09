<?php

namespace App\Filament\Resources\FaqSectionResource\Pages;

use App\Filament\Resources\FaqSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFaqSection extends EditRecord
{
    protected static string $resource = FaqSectionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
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