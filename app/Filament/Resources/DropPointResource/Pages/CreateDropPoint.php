<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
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
        // Konvertuojame naują struktūrą į tekstą
        if (isset($data['work_hours']) && is_array($data['work_hours'])) {
            $workHours = $data['work_hours'];
            
            foreach (['mondayFriday', 'saturday', 'sunday'] as $key) {
                if (isset($workHours[$key]) && is_array($workHours[$key])) {
                    // Jei pažymėta "Nedirba"
                    if (!empty($workHours[$key]['closed'])) {
                        $data['work_hours'][$key] = '-';
                    }
                    // Jei nustatytos valandos
                    elseif (!empty($workHours[$key]['from']) && !empty($workHours[$key]['to'])) {
                        $data['work_hours'][$key] = $workHours[$key]['from'] . ' - ' . $workHours[$key]['to'];
                    }
                    else {
                        $data['work_hours'][$key] = '-';
                    }
                }
            }
        }
        
        return $data;
    }
} 