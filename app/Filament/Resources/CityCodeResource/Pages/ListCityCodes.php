<?php

namespace App\Filament\Resources\CityCodeResource\Pages;

use App\Filament\Resources\CityCodeResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCityCodes extends ListRecords
{
    protected static string $resource = CityCodeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
