<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PricingResource\Pages;
use App\Models\Pricing;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PricingResource extends Resource
{
    protected static ?string $model = Pricing::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationLabel = 'Kainodara';

    protected static ?string $modelLabel = 'Kaina';

    protected static ?string $pluralModelLabel = 'Kainodara';

    protected static ?string $navigationGroup = 'Sistemos valdymas';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pagrindinė informacija')
                    ->schema([
                        Forms\Components\TextInput::make('order')
                            ->numeric()
                            ->required()
                            ->label('Eiliškumas')
                            ->helperText('Skaičius, kuris nustato eiliškumą sąraše')
                            ->default(0),

                        Forms\Components\Select::make('type')
                            ->options([
                                'weight' => 'Svoris (kg)',
                                'size' => 'Dydis (cm)',
                            ])
                            ->required()
                            ->label('Tipas')
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set) => $set('min_value', null))
                            ->afterStateUpdated(fn ($state, callable $set) => $set('max_value', null)),

                        Forms\Components\Select::make('category')
                            ->options([
                                'drop_point' => 'Drop Point',
                                'udrop' => 'LP EXPRESS (Paštomatas)',
                                'address' => 'Adresas',
                            ])
                            ->required()
                            ->label('Kategorija'),

                        Forms\Components\Select::make('route_type')
                            ->options([
                                'droppoint_to_droppoint' => 'Drop Point → Drop Point',
                                'droppoint_to_udrop' => 'Drop Point → LP EXPRESS',
                                'droppoint_to_address' => 'Drop Point → Adresas',
                                'office_to_droppoint' => 'Office → Drop Point',
                                'office_to_udrop' => 'Office → LP EXPRESS',
                                'office_to_address' => 'Office → Adresas',
                            ])
                            ->label('Maršrutas')
                            ->helperText('Pristatymo maršruto tipas'),

                        Forms\Components\Select::make('price_for')
                            ->options([
                                'sender' => 'Siuntėjas',
                                'driver' => 'Vezėjas',
                                'business_sender' => 'Verslo siuntėjas',
                            ])
                            ->required()
                            ->label('Kam kaina')
                            ->helperText('Kam skirta ši kaina'),

                        Forms\Components\TextInput::make('label')
                            ->required()
                            ->maxLength(255)
                            ->label('Pavadinimas')
                            ->helperText('Pvz.: "XS", "S", "M", "L", "XL" arba "0-5kg", "5-10kg"'),

                        Forms\Components\Textarea::make('description')
                            ->maxLength(500)
                            ->label('Aprašymas')
                            ->helperText('Pvz.: "8 x 18,5 x 61 cm" arba "0 kg to 5 kg"')
                            ->rows(2),
                    ])->columns(2),

                Forms\Components\Section::make('Kainos nustatymai')
                    ->schema([
                        Forms\Components\TextInput::make('min_value')
                            ->numeric()
                            ->step(0.01)
                            ->label('Minimali reikšmė')
                            ->helperText('Minimalus svoris (kg) arba palikite tuščią dydžiui')
                            ->visible(fn (callable $get) => $get('type') === 'weight'),

                        Forms\Components\TextInput::make('max_value')
                            ->numeric()
                            ->step(0.01)
                            ->label('Maksimali reikšmė')
                            ->helperText('Maksimalus svoris (kg) arba palikite tuščią dydžiui')
                            ->visible(fn (callable $get) => $get('type') === 'weight'),

                        Forms\Components\TextInput::make('price')
                            ->numeric()
                            ->step(0.01)
                            ->required()
                            ->label('Kaina siuntėjui (EUR)')
                            ->prefix('€')
                            ->helperText('Kaina siuntėjui eurais'),

                        Forms\Components\TextInput::make('driver_price')
                            ->numeric()
                            ->step(0.01)
                            ->label('Kaina vairuotojui (EUR)')
                            ->prefix('€')
                            ->helperText('Kaina vairuotojui eurais (nebūtina)'),
                    ])->columns(3),

                Forms\Components\Section::make('Statusas')
                    ->schema([
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktyvus')
                            ->helperText('Ar ši kaina yra aktyvi ir naudojama sistemoje')
                            ->default(true),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Eiliškumas')
                    ->sortable()
                    ->width(100),

                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'weight' => 'success',
                        'size' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'weight' => 'Svoris',
                        'size' => 'Dydis',
                        default => $state,
                    })
                    ->label('Tipas')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('category')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'drop_point' => 'primary',
                        'udrop' => 'success',
                        'address' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'drop_point' => 'Drop Point',
                        'udrop' => 'LP EXPRESS',
                        'address' => 'Adresas',
                        default => $state,
                    })
                    ->label('Kategorija')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('route_type')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'droppoint_to_droppoint' => 'primary',
                        'droppoint_to_udrop' => 'success',
                        'droppoint_to_address' => 'warning',
                        'office_to_droppoint' => 'info',
                        'office_to_udrop' => 'secondary',
                        'office_to_address' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'droppoint_to_droppoint' => 'Drop Point → Drop Point',
                        'droppoint_to_udrop' => 'Drop Point → LP EXPRESS',
                        'droppoint_to_address' => 'Drop Point → Adresas',
                        'office_to_droppoint' => 'Office → Drop Point',
                        'office_to_udrop' => 'Office → LP EXPRESS',
                        'office_to_address' => 'Office → Adresas',
                        default => '-',
                    })
                    ->label('Maršrutas')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('price_for')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'sender' => 'success',
                        'driver' => 'warning',
                        'business_sender' => 'info',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'sender' => 'Siuntėjas',
                        'driver' => 'Vairuotojas',
                        'business_sender' => 'Verslo siuntėjas',
                        default => $state,
                    })
                    ->label('Kam kaina')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('label')
                    ->label('Pavadinimas')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('description')
                    ->label('Aprašymas')
                    ->limit(30)
                    ->searchable(),

                Tables\Columns\TextColumn::make('min_value')
                    ->label('Min. reikšmė')
                    ->formatStateUsing(fn ($state, $record) => 
                        $record->type === 'weight' ? $state . ' kg' : '-'
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('max_value')
                    ->label('Maks. reikšmė')
                    ->formatStateUsing(fn ($state, $record) => 
                        $record->type === 'weight' ? $state . ' kg' : '-'
                    )
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('price')
                    ->label('Kaina siuntėjui')
                    ->money('EUR')
                    ->sortable()
                    ->color('success'),

                Tables\Columns\TextColumn::make('driver_price')
                    ->label('Kaina vairuotojui')
                    ->money('EUR')
                    ->sortable()
                    ->color('warning')
                    ->placeholder('Nenurodyta'),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktyvus')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Sukurta')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('d.m.Y H:i')
                    ->label('Atnaujinta')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'weight' => 'Svoris',
                        'size' => 'Dydis',
                    ])
                    ->label('Tipas'),

                Tables\Filters\SelectFilter::make('category')
                    ->options([
                        'drop_point' => 'Drop Point',
                        'udrop' => 'LP EXPRESS',
                        'address' => 'Adresas',
                    ])
                    ->label('Kategorija'),

                Tables\Filters\SelectFilter::make('route_type')
                    ->options([
                        'droppoint_to_droppoint' => 'Drop Point → Drop Point',
                        'droppoint_to_udrop' => 'Drop Point → LP EXPRESS',
                        'droppoint_to_address' => 'Drop Point → Adresas',
                        'office_to_droppoint' => 'Office → Drop Point',
                        'office_to_udrop' => 'Office → LP EXPRESS',
                        'office_to_address' => 'Office → Adresas',
                    ])
                    ->label('Maršrutas'),

                Tables\Filters\SelectFilter::make('price_for')
                    ->options([
                        'sender' => 'Siuntėjas',
                        'driver' => 'Vairuotojas',
                        'business_sender' => 'Verslo siuntėjas',
                    ])
                    ->label('Kam kaina'),

                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Aktyvus'),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Redaguoti'),
                Tables\Actions\DeleteAction::make()
                    ->label('Ištrinti'),
            ])
            ->defaultSort('route_type', 'asc')
            ->groups([
                Tables\Grouping\Group::make('price_for')
                    ->label('Kam kaina')
                    ->collapsible()
                    ->getTitleFromRecordUsing(fn (Pricing $record): string => match ($record->price_for) {
                        'sender' => 'Siuntėjas',
                        'driver' => 'Vairuotojas',
                        'business_sender' => 'Verslo siuntėjas',
                        default => $record->price_for,
                    }),
            ])
            ->defaultGroup('price_for');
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
            'index' => Pages\ListPricings::route('/'),
            'create' => Pages\CreatePricing::route('/create'),
            'edit' => Pages\EditPricing::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->orderBy('route_type')
            ->orderBy('price_for')
            ->orderBy('order')
            ->orderBy('type')
            ->orderBy('category');
    }
}
