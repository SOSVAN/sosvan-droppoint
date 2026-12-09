<?php

namespace App\Filament\Resources\BusinessSenderResource\Pages;

use App\Filament\Resources\BusinessSenderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBusinessSender extends EditRecord
{
    protected static string $resource = BusinessSenderResource::class;

    public function getTitle(): string
    {
        return 'Redaguoti verslo siuntėją';
    }

    public function getHeading(): string
    {
        return 'Redaguoti verslo siuntėją';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->label('Ištrinti'),
        ];
    }

    protected function getSaveFormAction(): Actions\Action
    {
        return parent::getSaveFormAction()
            ->label('Išsaugoti');
    }

    protected function getCancelFormAction(): Actions\Action
    {
        return parent::getCancelFormAction()
            ->label('Atšaukti');
    }
}
