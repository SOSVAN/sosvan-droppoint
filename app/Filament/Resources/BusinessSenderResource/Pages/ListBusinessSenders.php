<?php

namespace App\Filament\Resources\BusinessSenderResource\Pages;

use App\Filament\Resources\BusinessSenderResource;
use App\Models\BusinessSender;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListBusinessSenders extends ListRecords
{
    protected static string $resource = BusinessSenderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Naujas verslo siuntėjas'),
        ];
    }

    // Remove tabs; show a single list without tab filters
    // Filament will render no tabs if this method returns an empty array
    public function getTabs(): array
    {
        return [];
    }
}
