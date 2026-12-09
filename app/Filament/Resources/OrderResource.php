<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Models\DeliveryType;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Užsakymai';

    protected static ?string $modelLabel = 'Užsakymas';

    protected static ?string $pluralModelLabel = 'Užsakymai';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Siuntėjo informacija')
                ->schema([
                    Forms\Components\Select::make('sender_type')
                        ->label('Siuntėjo tipas')
                        ->options([
                            'registered' => 'Registruotas siuntėjas',
                            'business' => 'Verslo siuntėjas',
                            'guest' => 'Svečias (be registracijos)',
                        ])
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Forms\Set $set) {
                            // Reset dependent fields
                            $set('sender_id', null);
                            $set('business_sender_id', null);
                            
                            // Jei guest, nustatome sender_id = 1
                            if ($state === 'guest') {
                                $set('sender_id', 1);
                            }
                            
                            // Jei ne verslo siuntėjas, nustatome pickup_type į drop_point
                            if ($state !== 'business') {
                                $set('pickup_type', Order::PICKUP_TYPE_DROP_POINT);
                            }
                            
                            // Reset udrop_size kai keičiasi siuntėjo tipas
                            $set('udrop_size', null);
                        }),

                    Forms\Components\Select::make('sender_id')
                        ->label('Registruotas siuntėjas ')
                        ->options(function () {
                            // Grąžinti tik admin vartotoją
                            $adminUser = \App\Models\User::where('email', 'sosvanltd@gmail.com')
                                ->whereHas('sender')
                                ->with('sender')
                                ->first();
                            
                            if ($adminUser && $adminUser->sender) {
                                return [
                                    $adminUser->sender->id => "{$adminUser->name} {$adminUser->surname} ({$adminUser->email})"
                                ];
                            }
                            
                            return [];
                        })
                        ->searchable()
                        ->preload()
                        ->visible(fn (Forms\Get $get) => $get('sender_type') === 'registered')
                        ->required(fn (Forms\Get $get) => $get('sender_type') === 'registered'),

                    Forms\Components\Select::make('business_sender_id')
                        ->label('Verslo siuntėjas')
                        ->relationship('businessSender', 'business_name')
                        ->searchable()
                        ->preload()
                        ->visible(fn (Forms\Get $get) => $get('sender_type') === 'business')
                        ->required(fn (Forms\Get $get) => $get('sender_type') === 'business'),

                    Forms\Components\TextInput::make('sender_phone')
                        ->label('Siuntėjo telefonas')
                        ->required()
                        ->tel()
                        ->maxLength(20),
                        
                    Forms\Components\TextInput::make('recipient_phone')
                        ->label('Gavėjo telefonas')
                        ->required()
                        ->tel()
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Paėmimo informacija')
                ->schema([
                    Forms\Components\Select::make('pickup_type')
                        ->label('Paėmimo tipas')
                        ->options(function (Forms\Get $get) {
                            $senderType = $get('sender_type');
                            
                            // Tik verslo siuntėjams rodome ofiso opciją
                            if ($senderType === 'business') {
                                return [
                                    Order::PICKUP_TYPE_DROP_POINT => 'Drop Point',
                                    Order::PICKUP_TYPE_OFFICE => 'Ofisas',
                                ];
                            }
                            
                            // Kitiems siuntėjams tik Drop Point
                            return [
                                Order::PICKUP_TYPE_DROP_POINT => 'Drop Point',
                            ];
                        })
                        ->default(Order::PICKUP_TYPE_DROP_POINT)
                        ->required()
                        ->live()
                        ->reactive() // Pridėtas reactive() kad atsinaujintų kai keičiasi sender_type
                        ->afterStateUpdated(function ($state, Forms\Set $set) {
                            $set('pickup_id', null);
                            $set('pickup_city_id', null);
                            $set('pickup_address', null);
                            $set('pickup_address_city', null);
                            $set('pickup_zip_code', null);
                            
                            // Reset udrop_size kai keičiasi paėmimo tipas
                            $set('udrop_size', null);
                        }),

                    Forms\Components\Select::make('pickup_city_id')
                        ->label('Paėmimo miestas')
                        ->options(function () {
                            // Rodyti tik tuos miestus, kuriuose yra aktyvių drop pointų
                            return \App\Models\City::whereHas('dropPoints', function ($query) {
                                $query->where('is_active', 1)
                                      ->where('type', 'drop_point');
                            })->pluck('name', 'id');
                        })
                        ->searchable()
                        ->preload()
                        ->live()
                        ->visible(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_DROP_POINT)
                        ->required(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_DROP_POINT),

                    Forms\Components\Select::make('pickup_id')
                        ->label('Paėmimo Drop Point')
                        ->options(function (Forms\Get $get) {
                            $cityId = $get('pickup_city_id');
                            if (!$cityId) {
                                return [];
                            }
                            return \App\Models\DropPoint::where('city', $cityId)
                                ->where('type', 'drop_point')
                                ->where('is_active', 1)
                                ->get()
                                ->mapWithKeys(fn ($dp) => [
                                    $dp->id => "{$dp->address}"
                                ]);
                        })
                        ->searchable()
                        ->visible(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_DROP_POINT)
                        ->required(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_DROP_POINT),

                    Forms\Components\TextInput::make('pickup_address')
                        ->label('Ofiso adresas')
                        ->visible(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_OFFICE)
                        ->required(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_OFFICE)
                        ->maxLength(255),

                    Forms\Components\TextInput::make('pickup_address_city')
                        ->label('Ofiso miestas')
                        ->visible(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_OFFICE)
                        ->required(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_OFFICE)
                        ->maxLength(100),

                    Forms\Components\TextInput::make('pickup_zip_code')
                        ->label('Ofiso pašto kodas')
                        ->visible(fn (Forms\Get $get) => $get('pickup_type') === Order::PICKUP_TYPE_OFFICE)
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Pristatymo informacija')
                ->schema([
                    Forms\Components\Select::make('delivery_type_id')
                        ->label('Pristatymo tipas')
                        ->relationship('deliveryType', 'name')
                        ->getOptionLabelFromRecordUsing(fn ($record) => match ($record->name) {
                            'drop_point' => 'Drop Point',
                            'address' => 'Adresas',
                            default => $record->name,
                        })
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Forms\Set $set) {
                            $set('drop_off_id', null);
                            $set('delivery_city_id', null);
                            $set('drop_off_address', null);
                            $set('drop_off_apartment', null);
                            $set('drop_off_address_city', null);
                            $set('drop_off_zip_code', null);
                        }),

                    Forms\Components\Select::make('droppoint_type')
                        ->label('Drop Point tipas')
                        ->options([
                            'drop_point' => 'Drop Point',
                            'udrop' => 'LP EXPRESS',
                        ])
                        ->default('drop_point')
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'drop_point';
                        })
                        ->live()
                        ->afterStateUpdated(function ($state, Forms\Set $set) {
                            $set('drop_off_id', null);
                            $set('delivery_city_id', null);
                        }),

                    Forms\Components\Select::make('delivery_city_id')
                        ->label('Pristatymo miestas')
                        ->options(function (Forms\Get $get) {
                            $droppointType = $get('droppoint_type');
                            
                            // Jei droppoint_type nenustatytas, naudojame default reikšmę
                            if (!$droppointType) {
                                $droppointType = 'drop_point';
                            }
                            
                            // Rodyti tik tuos miestus, kuriuose yra aktyvių drop pointų nurodyto tipo
                            return \App\Models\City::whereHas('dropPoints', function ($query) use ($droppointType) {
                                $query->where('is_active', 1)
                                      ->where('type', $droppointType);
                            })->pluck('name', 'id');
                        })
                        ->searchable()
                        ->preload()
                        ->live()
                        ->reactive() // Pridėtas reactive()
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'drop_point';
                        })
                        ->required(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'drop_point';
                        }),

                    Forms\Components\Select::make('drop_off_id')
                        ->label('Pristatymo Drop Point')
                        ->options(function (Forms\Get $get) {
                            $cityId = $get('delivery_city_id');
                            $droppointType = $get('droppoint_type') ?? 'drop_point';
                            if (!$cityId) {
                                return [];
                            }
                            return \App\Models\DropPoint::where('city', $cityId)
                                ->where('type', $droppointType)
                                ->where('is_active', 1)
                                ->get()
                                ->mapWithKeys(fn ($dp) => [
                                    $dp->id => "{$dp->address}"
                                ]);
                        })
                        ->searchable()
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'drop_point';
                        })
                        ->required(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'drop_point';
                        }),

                    Forms\Components\TextInput::make('drop_off_address')
                        ->label('Pristatymo adresas')
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->required(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->maxLength(255),

                    Forms\Components\TextInput::make('drop_off_apartment')
                        ->label('Buto numeris')
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->maxLength(50),

                    Forms\Components\TextInput::make('drop_off_address_city')
                        ->label('Pristatymo miestas')
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->required(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->maxLength(100),

                    Forms\Components\TextInput::make('drop_off_zip_code')
                        ->label('Pristatymo pašto kodas')
                        ->visible(function (Forms\Get $get) {
                            $deliveryTypeId = $get('delivery_type_id');
                            if (!$deliveryTypeId) return false;
                            $deliveryType = \App\Models\DeliveryType::find($deliveryTypeId);
                            return $deliveryType && $deliveryType->name === 'address';
                        })
                        ->maxLength(20),
                ])->columns(2),

            Forms\Components\Section::make('Siuntos informacija')
                ->schema([
                    Forms\Components\TextInput::make('order_weight')
                        ->label('Svoris (kg)')
                        ->numeric()
                        ->default(0)
                        ->visible(fn (Forms\Get $get) => $get('droppoint_type') !== 'udrop'),

                    Forms\Components\Select::make('udrop_size')
                        ->label('LP EXPRESS dydis')
                        ->options(function (Forms\Get $get) {
                            $senderType = $get('sender_type');
                            $pickupType = $get('pickup_type');
                            
                            // Nustatyti price_for pagal siuntėjo tipą
                            $priceFor = $senderType === 'business' ? 'business_sender' : 'sender';
                            
                            // Nustatyti route_type pagal paėmimo tipą
                            $routeType = ($pickupType === 'office') 
                                ? 'office_to_udrop' 
                                : 'droppoint_to_udrop';
                            
                            return \App\Models\Pricing::where('type', 'size')
                                ->where('category', 'udrop')
                                ->where('is_active', true)
                                ->where('price_for', $priceFor)
                                ->where('route_type', $routeType)
                                ->orderBy('order')
                                ->get()
                                ->mapWithKeys(fn ($p) => [
                                    $p->id => $p->label . ($p->description ? " ({$p->description})" : '')
                                ]);
                        })
                        ->reactive() // Atsinaujina kai keičiasi sender_type arba pickup_type
                        ->visible(fn (Forms\Get $get) => $get('droppoint_type') === 'udrop')
                        ->required(fn (Forms\Get $get) => $get('droppoint_type') === 'udrop'),

                    Forms\Components\TextInput::make('item_price')
                        ->label('Siuntos vertė (EUR)')
                        ->numeric()
                        ->default(0)
                        ->required(),

                    Forms\Components\Textarea::make('order_description')
                        ->label('Siuntos aprašymas')
                        ->rows(3)
                        ->columnSpanFull(),

                    Forms\Components\Select::make('order_type')
                        ->label('Užsakymo tipas')
                        ->options([
                            'Personal' => 'Asmeninis',
                            'Business' => 'Verslo',
                        ])
                        ->default('Personal')
                        ->required(),

                    Forms\Components\Toggle::make('fragile')
                        ->label('Trapi siunta')
                        ->default(false),

                    Forms\Components\Placeholder::make('price_info')
                        ->label('Kaina')
                        ->content('Kaina bus apskaičiuota automatiškai pagal maršrutą ir siuntos parametrus')
                        ->columnSpanFull(),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(fn ($record) => static::getUrl('view', ['record' => $record]))
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10)
            ->columns([
                Tables\Columns\TextColumn::make('sender_name')
                    ->label('Siuntėjas')
                    ->badge()
                    ->color(fn ($record) => $record->businessSender ? 'primary' : 'gray')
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
                    }),
                Tables\Columns\TextColumn::make('shipment_code')
                    ->label('Siuntos kodas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order_id')
                    ->label('Užsakymo ref')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(function (string $state) {
                        return match ($state) {
                            Order::STATUS_UNPAYED => 'Neapmokėta',
                            Order::STATUS_PENDING => 'Ruošiama kurjeriui',
                            Order::STATUS_READY_TO_PICK_UP => 'Ieškomas kurjeris',
                            Order::STATUS_RESERVED => 'Atvyksta kurjeris',
                            Order::STATUS_SHIPPING => 'Vykdomas pristatymas',
                            Order::STATUS_COLLECTED => 'Gavėjas paėmė siuntą',
                            Order::STATUS_DELIVERED => 'Siunta pristatyta',
                            Order::STATUS_HIDDEN => 'Paslėptas',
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
                    ])
                    ->label('Būsena')
                    ->sortable(),
                Tables\Columns\TextColumn::make('route')
                    ->label('Maršrutas')
                    ->state(function ($record) {
                        $from = match ($record->pickup_type) {
                            'drop_point' => 'Drop Point',
                            'office' => 'Ofisas',
                            default => (string) $record->pickup_type,
                        };

                        // If delivery drop point type is udrop, show Udrop regardless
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
                Tables\Columns\TextColumn::make('pickupCity.name')
                    ->label('Paėmimo miestas')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('deliveryCity.name')
                    ->label('Pristatymo miestas')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('dropOffDropPoint.type')
                    ->label('Drop point tipas')
                    ->formatStateUsing(function ($state) {
                        return match ($state) {
                            'drop_point' => 'Drop Point',
                            'udrop' => 'LP EXPRESS',
                            default => $state,
                        };
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('drop_off_address')
                    ->label('Pristatymo adresas')
                    ->formatStateUsing(fn ($state, $record) => $record->formatted_drop_off_address ?: '—')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('fragile')
                    ->boolean()
                    ->label('Trapi')
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('sender_phone')
                    ->label('Siuntėjo tel.'),
                Tables\Columns\TextColumn::make('recipient_phone')
                    ->label('Gavėjo tel.'),
                Tables\Columns\TextColumn::make('driver.user.phone')
                    ->label('Vežėjo tel.')
                    ->default('—')
                    ->formatStateUsing(function ($state, $record) {
                        return $record->driver && $record->driver->user ? $record->driver->user->phone : '—';
                    }),
                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Vežėjas')
                    ->default('—')
                    ->formatStateUsing(function ($state, $record) {
                        if (!$record->driver || !$record->driver->user) {
                            return '—';
                        }
                        return trim($record->driver->user->name . ' ' . ($record->driver->user->surname ?? ''));
                    }),
                Tables\Columns\TextColumn::make('price')
                    ->money('eur')
                    ->label('Kaina'),
                Tables\Columns\TextColumn::make('pickup_deadline_note')
                    ->label('Pervežimo informacija')
                    ->default('—')
                    ->badge()
                    ->color('warning')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->label('Sukurta')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        Order::STATUS_UNPAYED => 'Neapmokėta',
                        Order::STATUS_PENDING => 'Ruošiama kurjeriui',
                        Order::STATUS_READY_TO_PICK_UP => 'Ieškomas kurjeris',
                        Order::STATUS_RESERVED => 'Atvyksta kurjeris',
                        Order::STATUS_SHIPPING => 'Vykdomas pristatymas',
                        Order::STATUS_COLLECTED => 'Gavėjas paėmė siuntą',
                        Order::STATUS_DELIVERED => 'Siunta pristatyta',
                        Order::STATUS_HIDDEN => 'Paslėptas',
                    ])
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->label('Būsena'),
                Tables\Filters\SelectFilter::make('delivery_type_id')
                    ->options(function () {
                        return DeliveryType::query()
                            ->pluck('name', 'id')
                            ->map(function ($key) {
                                return match ($key) {
                                    'drop_point' => 'Drop Point',
                                    'address' => 'Adresas',
                                    default => (string) $key,
                                };
                            })
                            ->toArray();
                    })
                    ->label('Pristatymo tipas'),
                Tables\Filters\SelectFilter::make('drop_off_id')
                    ->relationship('dropOffDropPoint', 'name')
                    ->label('Pristatymo punktas')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('pickup_type')
                    ->options([
                        Order::PICKUP_TYPE_DROP_POINT => 'Drop Point',
                        Order::PICKUP_TYPE_OFFICE => 'Ofisas',
                    ])
                    ->label('Paėmimo tipas'),
                Tables\Filters\SelectFilter::make('pickup_city_id')
                    ->relationship('pickupCity', 'name')
                    ->label('Paėmimo miestas')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('delivery_city_id')
                    ->relationship('deliveryCity', 'name')
                    ->label('Pristatymo miestas')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\Action::make('edit_deadline_note')
                    ->label('Redaguoti pervežimo informaciją')
                    ->icon('heroicon-o-pencil')
                    ->color('warning')
                    ->modalHeading('Redaguoti pervežimo informaciją')
                    ->modalDescription('Įveskite svarbiausią informaciją apie siuntos paėmimą ir pristatymą (maks. 150 simbolių)')
                    ->modalSubmitActionLabel('Išsaugoti')
                    ->modalCancelActionLabel('Atšaukti')
                    ->form([
                        Forms\Components\Textarea::make('pickup_deadline_note')
                            ->label('Pervežimo informacija')
                            ->placeholder('Pvz.: Paimti nuo 10 val. ir pristatyti iki 18 val.')
                            ->maxLength(150)
                            ->rows(3)
                            ->helperText('Maksimalus simbolių skaičius: 150'),
                    ])
                    ->fillForm(fn ($record) => [
                        'pickup_deadline_note' => $record->pickup_deadline_note,
                    ])
                    ->action(function ($record, array $data) {
                        $record->update([
                            'pickup_deadline_note' => $data['pickup_deadline_note'],
                        ]);
                    })
                    ->successNotificationTitle('Pervežimo informacija atnaujinta'),
                    
                Tables\Actions\DeleteAction::make()
                    ->label('Ištrinti')
                    ->requiresConfirmation()
                    ->modalHeading('Ištrinti užsakymą')
                    ->modalDescription('Ar tikrai norite ištrinti šį užsakymą? Šis veiksmas negrįžtamas.')
                    ->modalSubmitActionLabel('Taip, ištrinti')
                    ->visible(fn (Order $record): bool => ! $record->hasLockedBusinessInvoice()),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('deleteSelected')
                        ->label('Ištrinti pasirinktus')
                        ->icon('heroicon-o-trash')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->modalHeading('Ištrinti pasirinktus užsakymus')
                        ->modalDescription('Ar tikrai norite ištrinti pasirinktus užsakymus? Šis veiksmas negrįžtamas.')
                        ->modalSubmitActionLabel('Taip, ištrinti')
                        ->action(function (\Illuminate\Support\Collection $records): void {
                            $lockedOrders = $records->filter(fn (Order $record): bool => $record->hasLockedBusinessInvoice());

                            if ($lockedOrders->isNotEmpty()) {
                                Notification::make()
                                    ->title('Negalima ištrinti pasirinktų užsakymų')
                                    ->body('Bent vienas užsakymas yra įtrauktas į išrašytą arba apmokėtą mėnesinę sąskaitą.')
                                    ->danger()
                                    ->send();

                                return;
                            }

                            $records->each(fn (Order $record) => $record->delete());

                            Notification::make()
                                ->title('Užsakymai ištrinti')
                                ->success()
                                ->send();
                        })
                        ->deselectRecordsAfterCompletion(),
                    
                    Tables\Actions\BulkAction::make('mark_as_delivered')
                        ->label('Pažymėti kaip pristatytus')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Pažymėti kaip pristatytus')
                        ->modalDescription('Ar tikrai norite pažymėti pasirinktus užsakymus kaip pristatytus?')
                        ->modalSubmitActionLabel('Taip, pažymėti')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => Order::STATUS_DELIVERED]);
                            });
                        }),
                    
                    Tables\Actions\BulkAction::make('mark_as_collected')
                        ->label('Pažymėti kaip paimtus')
                        ->icon('heroicon-o-archive-box')
                        ->color('success')
                        ->requiresConfirmation()
                        ->modalHeading('Pažymėti kaip paimtus')
                        ->modalDescription('Ar tikrai norite pažymėti pasirinktus užsakymus kaip paimtus?')
                        ->modalSubmitActionLabel('Taip, pažymėti')
                        ->action(function ($records) {
                            $records->each(function ($record) {
                                $record->update(['status' => Order::STATUS_COLLECTED]);
                            });
                        }),
                ]),
            ])
            ->headerActions([])
            ->emptyStateHeading('Užsakymų nėra');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with([
                'pickupCity',
                'deliveryCity',
                'deliveryType',
                'pickupDropPoint',
                'dropOffDropPoint',
                'orderDetails',
                'orderCodes',
                'driver.user',
            ]);
    }
}
