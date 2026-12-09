<?php

namespace App\Filament\Resources\FaqSectionResource\Pages;

use App\Filament\Resources\FaqSectionResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewFaqSection extends ViewRecord
{
    protected static string $resource = FaqSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
} 