<?php

namespace App\Filament\Resources\DropPointResource\Pages;

use App\Filament\Resources\DropPointResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Grid;

class ViewDropPoint extends ViewRecord
{
    protected static string $resource = DropPointResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Pagrindinė informacija')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('user.name')
                                    ->label('Vartotojas')
                                    ->helperText(fn ($record) => $record->user?->email ?? 'N/A'),
                                TextEntry::make('cityRelation.name')
                                    ->label('Miestas'),
                                TextEntry::make('address')
                                    ->label('Adresas'),
                                TextEntry::make('zip_code')
                                    ->label('Pašto kodas'),
                                TextEntry::make('drop_point_code')
                                    ->label('Drop Point kodas'),
                                TextEntry::make('is_active')
                                    ->label('Aktyvus')
                                    ->badge()
                                    ->color(fn (string $state): string => match ($state) {
                                        '1' => 'success',
                                        '0' => 'danger',
                                        default => 'gray',
                                    })
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        '1' => 'Aktyvus',
                                        '0' => 'Neaktyvus',
                                        default => 'Nežinoma',
                                    }),
                            ]),
                    ]),
                Section::make('Koordinatės')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('coordinates.latitude')
                                    ->label('Platuma'),
                                TextEntry::make('coordinates.longitude')
                                    ->label('Ilguma'),
                            ])
                            ->visible(fn ($record) => !empty($record->coordinates)),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->visible(fn ($record) => !empty($record->coordinates)),
                Section::make('Darbo valandos')
                    ->schema([
                        Grid::make(1)
                            ->schema([
                                TextEntry::make('work_hours.mondayFriday')
                                    ->label('Pirmadienis - Penktadienis'),
                                TextEntry::make('work_hours.saturday')
                                    ->label('Šeštadienis'),
                                TextEntry::make('work_hours.sunday')
                                    ->label('Sekmadienis'),
                            ])
                            ->visible(fn ($record) => !empty($record->work_hours)),
                    ])
                    ->collapsible()
                    ->collapsed()
                    ->visible(fn ($record) => !empty($record->work_hours)),
                Section::make('Statistika')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextEntry::make('receiver_collects_package_count')
                                    ->label('Gavėjas paima siuntą skaičius'),
                                TextEntry::make('sender_hands_over_package_count')
                                    ->label('Siuntėjas perduoda siuntą skaičius'),
                                TextEntry::make('carrier_picks_up_package_count')
                                    ->label('Vežėjas paima siuntą skaičius'),
                                TextEntry::make('carrier_delivers_package_count')
                                    ->label('Vežėjas pristato siuntą skaičius'),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }
} 