<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
use App\Support\DropPointWorkHours;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDropPoint extends EditRecord
{
    protected static string $resource = DropPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
    
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['work_hours'] = DropPointWorkHours::toFormState($data['work_hours'] ?? null);
        $data['accepted_shipment_types'] = array_values(array_intersect(
            \App\Models\DropPoint::SHIPMENT_TYPES,
            (array) ($data['accepted_shipment_types'] ?? []),
        )) ?: [\App\Models\DropPoint::SHIPMENT_STANDARD];

        return $data;
    }
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['work_hours'] = DropPointWorkHours::toStorage($data['work_hours'] ?? null);

        return $data;
    }
} 