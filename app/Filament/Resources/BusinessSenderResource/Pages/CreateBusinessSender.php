<?php

namespace App\Filament\Resources\BusinessSenderResource\Pages;

use App\Filament\Resources\BusinessSenderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateBusinessSender extends CreateRecord
{
    protected static string $resource = BusinessSenderResource::class;

    public function getTitle(): string
    {
        return 'Naujas verslo siuntėjas';
    }

    public function getHeading(): string
    {
        return 'Naujas verslo siuntėjas';
    }

    protected function getCreateFormAction(): Actions\Action
    {
        return parent::getCreateFormAction()
            ->label('Sukurti');
    }

    protected function getCancelFormAction(): Actions\Action
    {
        return parent::getCancelFormAction()
            ->label('Atšaukti');
    }
}
