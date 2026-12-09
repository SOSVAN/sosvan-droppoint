<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use App\Models\Pricing;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Pagrindinė informacija')
                    ->schema([
                        Infolists\Components\TextEntry::make('order_id')->label('Užsakymo ref'),
                        Infolists\Components\TextEntry::make('shipment_code')->label('Siuntos kodas'),
                        Infolists\Components\TextEntry::make('status')
                            ->label('Būsena')
                            ->badge()
                            ->formatStateUsing(function (string $state) {
                                return match ($state) {
                                    \App\Models\Order::STATUS_UNPAYED => 'Neapmokėta',
                                    \App\Models\Order::STATUS_PENDING => 'Laukiama',
                                    \App\Models\Order::STATUS_READY_TO_PICK_UP => 'Paruošta',
                                    \App\Models\Order::STATUS_RESERVED => 'Rezervuota',
                                    \App\Models\Order::STATUS_SHIPPING => 'Vykdoma',
                                    \App\Models\Order::STATUS_COLLECTED => 'Priimta',
                                    \App\Models\Order::STATUS_DELIVERED => 'Pristatyta',
                                    \App\Models\Order::STATUS_HIDDEN => 'Paslėpta',
                                    default => $state,
                                };
                            })
                            ->color(fn (string $state) => match (true) {
                                in_array($state, [\App\Models\Order::STATUS_PENDING, \App\Models\Order::STATUS_READY_TO_PICK_UP]) => 'primary',
                                $state === \App\Models\Order::STATUS_RESERVED => 'warning',
                                in_array($state, [\App\Models\Order::STATUS_SHIPPING, \App\Models\Order::STATUS_COLLECTED]) => 'info',
                                $state === \App\Models\Order::STATUS_DELIVERED => 'success',
                                $state === \App\Models\Order::STATUS_UNPAYED => 'danger',
                                $state === \App\Models\Order::STATUS_HIDDEN => 'gray',
                                default => 'gray',
                            }),
                        Infolists\Components\TextEntry::make('price')->label('Kaina')->money('eur'),
                        Infolists\Components\TextEntry::make('created_at')->label('Sukurta')->dateTime(),
                    ])->columns(4),

                Infolists\Components\Section::make('Siuntėjas / Kontaktai')
                    ->schema([
                        Infolists\Components\TextEntry::make('sender_name')
                            ->label('Siuntėjas')
                            ->state(function ($record) {
                                if ($record->businessSender) {
                                    return $record->businessSender->business_name;
                                }
                                if ($record->sender_id == 1) {
                                    return 'Siuntėjas (be registracijos)';
                                }
                                return $record->sender?->user?->name
                                    ? ($record->sender->user->name . ' ' . ($record->sender->user->surname ?? ''))
                                    : ('Siuntėjas #' . $record->sender_id);
                            }),
                        Infolists\Components\TextEntry::make('sender_phone')->label('Siuntėjo tel.'),
                        Infolists\Components\TextEntry::make('recipient_phone')->label('Gavėjo tel.'),
                        Infolists\Components\IconEntry::make('fragile')->boolean()->label('Trapi'),
                    ])->columns(4),

                Infolists\Components\Section::make('Maršrutas')
                    ->schema([
                        Infolists\Components\TextEntry::make('pickup_overview')
                            ->label('Paėmimo vieta')
                            ->state(function ($record) {
                                // Drop point pickup
                                if ($record->pickup_type === 'drop_point') {
                                    $dp = $record->pickupDropPoint;
                                    $city = $record->pickupCity?->name;
                                    if ($dp) {
                                        return "Drop Point: {$dp->name} ({$city}), {$dp->address}, {$dp->zip_code}";
                                    }
                                    return "Drop Point ({$city})";
                                }
                                // Office pickup
                                if ($record->pickup_type === 'office') {
                                    $addr = trim(($record->pickup_address ?? '') . ', ' . ($record->pickup_address_city ?? '') . ' ' . ($record->pickup_zip_code ?? ''));
                                    return $addr !== ',' ? "Ofisas: {$addr}" : 'Ofisas';
                                }
                                return (string) $record->pickup_type;
                            }),
                        
                        Infolists\Components\TextEntry::make('pickup_deadline_note')
                            ->label('Pervežimo informacija')
                            ->badge()
                            ->color('warning')
                            ->visible(fn ($record) => !empty($record->pickup_deadline_note)),

                        Infolists\Components\TextEntry::make('delivery_overview')
                            ->label('Pristatymo vieta')
                            ->state(function ($record) {
                                // If delivery is via droppoint and its type is udrop
                                $deliveryTypeKey = $record->deliveryType?->name;
                                if ($record->dropOffDropPoint && $record->dropOffDropPoint->type === 'udrop') {
                                    $dp = $record->dropOffDropPoint;
                                    $city = $record->deliveryCity?->name;
                                    return "LP EXPRESS: {$dp->name} ({$city}), {$dp->address}, {$dp->zip_code}";
                                }
                                // Regular drop point delivery
                                if ($deliveryTypeKey === 'drop_point') {
                                    $dp = $record->dropOffDropPoint;
                                    $city = $record->deliveryCity?->name;
                                    if ($dp) {
                                        return "Drop Point: {$dp->name} ({$city}), {$dp->address}, {$dp->zip_code}";
                                    }
                                    return "Drop Point ({$city})";
                                }
                                // Address delivery
                                if ($deliveryTypeKey === 'address') {
                                    return $record->formatted_drop_off_address
                                        ? "Adresas: {$record->formatted_drop_off_address}"
                                        : 'Adresas';
                                }
                                return (string) $deliveryTypeKey;
                            }),
                    ])->columns(2),

                Infolists\Components\Section::make('Siuntos informacija')
                    ->schema([
                        Infolists\Components\TextEntry::make('orderDetails.item_price')->label('Siuntos vertė (EUR)'),
                        Infolists\Components\TextEntry::make('orderDetails.order_weight')
                            ->label('Svoris (kg)')
                            ->visible(fn ($record) => !($record->dropOffDropPoint && $record->dropOffDropPoint->type === 'udrop')),
                        Infolists\Components\TextEntry::make('orderDetails.udrop_size')
                            ->label('LP EXPRESS dydis')
                            ->formatStateUsing(function ($state) {
                                if (!$state) {
                                    return '—';
                                }
                                $pricing = Pricing::where('type', 'size')->where('category', 'udrop')->find($state);
                                if ($pricing) {
                                    $desc = $pricing->description ? " ({$pricing->description})" : '';
                                    return $pricing->label . $desc;
                                }
                                return (string) $state;
                            })
                            ->visible(fn ($record) => $record->dropOffDropPoint && $record->dropOffDropPoint->type === 'udrop'),
                        Infolists\Components\TextEntry::make('orderDetails.order_description')->label('Aprašymas')->columnSpanFull(),
                    ])->columns(3),

                Infolists\Components\Section::make('Vežėjas')
                    ->schema([
                        Infolists\Components\TextEntry::make('driver.user.name')
                            ->label('Vežėjas')
                            ->formatStateUsing(function ($state, $record) {
                                if (!$record->driver || !$record->driver->user) {
                                    return 'Nepriskirtas';
                                }
                                return trim($record->driver->user->name . ' ' . ($record->driver->user->surname ?? ''));
                            }),
                        Infolists\Components\TextEntry::make('driver.user.phone')
                            ->label('Vežėjo tel.')
                            ->default('—'),
                        Infolists\Components\TextEntry::make('driver.user.email')
                            ->label('Vežėjo el. paštas')
                            ->default('—'),
                    ])->columns(3)
                    ->visible(fn ($record) => $record->driver_id !== null),

                Infolists\Components\Section::make('Siuntos kodai')
                    ->schema([
                        Infolists\Components\TextEntry::make('orderCodes.sender_code')
                            ->label('Siuntėjo kodas')
                            ->badge()
                            ->color('primary')
                            ->visible(fn ($record) => $record->orderCodes && $record->orderCodes->sender_code),
                        Infolists\Components\TextEntry::make('orderCodes.recipient_code')
                            ->label('Gavėjo kodas')
                            ->badge()
                            ->color('success')
                            ->visible(fn ($record) => $record->orderCodes && $record->orderCodes->recipient_code),
                    ])->columns(2),
            ]);
    }
}
