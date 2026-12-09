<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
use App\Support\DropPointWorkHours;
use Filament\Resources\Pages\CreateRecord;

class CreateDropPoint extends CreateRecord
{
    protected static string $resource = DropPointResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['work_hours'] = DropPointWorkHours::toStorage($data['work_hours'] ?? null);

        return $data;
    }
} 