<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
use App\Models\City;
use App\Services\LpExpressCsvImport;
use Filament\Actions;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListDropPoints extends ListRecords
{
    protected static string $resource = DropPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
            Actions\Action::make('importTerminals')
                ->label('Importuoti paštomatus')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->form([
                    FileUpload::make('csv_file')
                        ->label('CSV failas')
                        ->acceptedFileTypes(['text/csv', 'application/csv', 'text/plain'])
                        ->required()
                        ->helperText('Įkelkite CSV failą su paštomatų duomenimis'),
                    Select::make('type')
                        ->label('Paštomatų tipas')
                        ->options([
                            'udrop' => 'LP EXPRESS',
                        ])
                        ->default('udrop')
                        ->required(),
                    Select::make('cities')
                        ->label('Miestai')
                        ->options(function () {
                            return City::orderBy('name')->pluck('name', 'name');
                        })
                        ->multiple()
                        ->searchable()
                        ->required()
                        ->default(['Vilnius', 'Kaunas', 'Klaipėda'])
                        ->helperText('Pasirinkite miestus, kurių paštomatus importuoti'),
                ])
                ->action(function (array $data) {
                    try {
                        $filePath = storage_path('app/public/' . $data['csv_file']);
                        
                        $importService = new LpExpressCsvImport();
                        $result = $importService->import(
                            $filePath,
                            $data['cities'],
                            $data['type']
                        );

                        $message = "Sėkmingai importuota: {$result['imported']} paštomatų. Praleista: {$result['skipped']}.";
                        if (!empty($result['errors'])) {
                            $message .= "\nKlaidos: " . implode(', ', array_slice($result['errors'], 0, 5));
                        }

                        Notification::make()
                            ->title('Importas baigtas')
                            ->body($message)
                            ->success()
                            ->send();

                    } catch (\Exception $e) {
                        Notification::make()
                            ->title('Importo klaida')
                            ->body('Įvyko klaida: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }
}
