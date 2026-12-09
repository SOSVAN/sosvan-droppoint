<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\Action::make('unblock_driver')
                ->label('Atblokuoti vairuotoją')
                ->icon('heroicon-o-lock-open')
                ->color('success')
                ->visible(fn ($record) => $record->driver && $record->driver->is_blocked)
                ->requiresConfirmation()
                ->action(function ($record) {
                    $driver = $record->driver;
                    $driver->is_blocked = false;
                    $driver->save();
                    
                    \Filament\Notifications\Notification::make()
                        ->success()
                        ->title('Vairuotojas atblokuotas')
                        ->body("Vairuotojas {$record->name} {$record->surname} dabar gali rezervuoti užsakymus.")
                        ->send();
                }),
        ];
    }
} 