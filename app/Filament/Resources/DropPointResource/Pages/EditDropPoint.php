<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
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
        // Konvertuojame seną teksto formatą į naują struktūrą
        if (isset($data['work_hours']) && is_array($data['work_hours'])) {
            $workHours = $data['work_hours'];
            
            // Konvertuojame kiekvieną dienų kategoriją
            foreach (['mondayFriday', 'saturday', 'sunday'] as $key) {
                if (isset($workHours[$key]) && is_string($workHours[$key])) {
                    $value = trim($workHours[$key]);
                    
                    // Jei "-" arba tuščias, žymime kaip nedirba
                    if ($value === '-' || empty($value)) {
                        $data['work_hours'][$key] = [
                            'from' => null,
                            'to' => null,
                            'closed' => true,
                        ];
                    }
                    // Jei formatas "HH:MM - HH:MM"
                    elseif (preg_match('/^(\d{1,2}:\d{2})\s*-\s*(\d{1,2}:\d{2})$/', $value, $matches)) {
                        $data['work_hours'][$key] = [
                            'from' => $matches[1],
                            'to' => $matches[2],
                            'closed' => false,
                        ];
                    }
                }
            }
        }
        
        return $data;
    }
    
    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Konvertuojame naują struktūrą atgal į tekstą (backward compatibility)
        // arba saugome naują struktūrą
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