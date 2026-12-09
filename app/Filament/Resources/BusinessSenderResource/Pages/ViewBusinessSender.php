<?php

namespace App\Filament\Resources\BusinessSenderResource\Pages;

use App\Filament\Resources\BusinessSenderResource;
use Filament\Actions\Action;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewBusinessSender extends ViewRecord
{
    protected static string $resource = BusinessSenderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('billing')
                ->label('Sąskaitos ir užsakymai')
                ->icon('heroicon-o-document-text')
                ->color('gray')
                ->url(fn (): string => BusinessSenderResource::getUrl('billing', [
                    'record' => $this->getRecord(),
                ])),
        ];
    }

    public function getTitle(): string
    {
        return 'Peržiūrėti verslo siuntėją';
    }

    public function getHeading(): string
    {
        return 'Peržiūrėti verslo siuntėją';
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Verslo informacija')
                    ->schema([
                        TextEntry::make('business_name')
                            ->label('Verslo pavadinimas'),
                        TextEntry::make('business_code')
                            ->label('Verslo kodas'),
                        TextEntry::make('business_phone')
                            ->label('Verslo telefonas'),
                        TextEntry::make('business_address')
                            ->label('Verslo adresas'),
                        TextEntry::make('business_city')
                            ->label('Miestas'),
                        TextEntry::make('business_zip_code')
                            ->label('Pašto kodas'),
                        TextEntry::make('vat_number')
                            ->label('PVM kodas'),
                        TextEntry::make('is_active')
                            ->label('Aktyvus')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                '1' => 'success',
                                '0' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                '1' => 'Taip',
                                '0' => 'Ne',
                                default => 'Nežinoma',
                            }),
                        TextEntry::make('admin_verified')
                            ->label('Patvirtintas administratoriaus')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                '1' => 'success',
                                '0' => 'warning',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                '1' => 'Taip',
                                '0' => 'Ne',
                                default => 'Nežinoma',
                            }),
                        TextEntry::make('monthly_billing_enabled')
                            ->label('Mėnesinis atsiskaitymas')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                '1' => 'success',
                                '0' => 'gray',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                '1' => 'Įjungta',
                                '0' => 'Išjungta',
                                default => 'Nežinoma',
                            }),
                    ])
                    ->columns(2),

                Section::make('Sandėlio adresai')
                    ->schema([
                        RepeatableEntry::make('warehouseAddresses')
                            ->label('')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        TextEntry::make('address')
                                            ->label('Adresas')
                                            ->columnSpanFull(),
                                        TextEntry::make('city')
                                            ->label('Miestas'),
                                        TextEntry::make('zip_code')
                                            ->label('Pašto kodas'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
