<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrdersWidget extends BaseWidget
{
    protected static ?string $heading = 'Naujausios siuntos';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->latest('created_at')
                    ->limit(5)
                    ->with(['deliveryType', 'pickupCity', 'deliveryCity', 'dropOffDropPoint', 'businessSender', 'sender.user'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('shipment_code')->label('Siuntos kodas')->searchable(),
                Tables\Columns\TextColumn::make('sender_name')
                    ->label('Siuntėjas')
                    ->state(function ($record) {
                        if ($record->businessSender) {
                            return $record->businessSender->business_name . ' (Verslas)';
                        }
                        if ($record->sender_id == 1) {
                            return 'Siuntėjas (be registracijos)';
                        }
                        return $record->sender?->user?->name
                            ? ($record->sender->user->name . ' ' . ($record->sender->user->surname ?? ''))
                            : ('Siuntėjas #' . $record->sender_id);
                    })
                    ->badge()
                    ->color(fn ($record) => $record->businessSender ? 'primary' : 'gray'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Būsena')
                    ->badge()
                    ->formatStateUsing(function (string $state) {
                        return match ($state) {
                            Order::STATUS_UNPAYED => 'Neapmokėta',
                            Order::STATUS_PENDING => 'Laukiama',
                            Order::STATUS_READY_TO_PICK_UP => 'Paruošta',
                            Order::STATUS_RESERVED => 'Rezervuota',
                            Order::STATUS_SHIPPING => 'Vykdoma',
                            Order::STATUS_COLLECTED => 'Priimta',
                            Order::STATUS_DELIVERED => 'Pristatyta',
                            Order::STATUS_HIDDEN => 'Paslėpta',
                            default => $state,
                        };
                    })
                    ->colors([
                        'primary' => fn (string $state) => in_array($state, [Order::STATUS_PENDING, Order::STATUS_READY_TO_PICK_UP]),
                        'warning' => fn (string $state) => in_array($state, [Order::STATUS_RESERVED]),
                        'info' => fn (string $state) => in_array($state, [Order::STATUS_SHIPPING, Order::STATUS_COLLECTED]),
                        'success' => fn (string $state) => in_array($state, [Order::STATUS_DELIVERED]),
                        'danger' => fn (string $state) => in_array($state, [Order::STATUS_UNPAYED]),
                        'gray' => fn (string $state) => in_array($state, [Order::STATUS_HIDDEN]),
                    ]),
                Tables\Columns\TextColumn::make('route')
                    ->label('Maršrutas')
                    ->state(function ($record) {
                        $from = match ($record->pickup_type) {
                            'drop_point' => 'Drop Point',
                            'office' => 'Ofisas',
                            default => (string) $record->pickup_type,
                        };
                        if ($record->dropOffDropPoint && $record->dropOffDropPoint->type === 'udrop') {
                            $to = 'LP EXPRESS';
                        } else {
                            $deliveryKey = $record->deliveryType?->name;
                            $to = match ($deliveryKey) {
                                'drop_point' => 'Drop Point',
                                'address' => 'Adresas',
                                default => (string) $deliveryKey,
                            };
                        }
                        return $from . ' — ' . $to;
                    }),
                Tables\Columns\TextColumn::make('created_at')->label('Sukurta')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([])
            ->recordUrl(fn ($record) => route('filament.admin.resources.orders.view', $record));
    }
}

