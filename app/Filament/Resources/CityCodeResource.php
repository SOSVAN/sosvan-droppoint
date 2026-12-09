<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CityCodeResource\Pages;
use App\Models\CityCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;

class CityCodeResource extends Resource
{
    protected static ?string $model = CityCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';
    
    protected static ?string $navigationLabel = 'Miestų kodai';
    
    protected static ?string $modelLabel = 'Miesto kodas';
    
    protected static ?string $pluralModelLabel = 'Miestų kodai';
    
    protected static ?string $navigationGroup = 'CMS';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('city_id')
                    ->label('Miestas')
                    ->relationship('city', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable()
                    ->live()
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        if ($state) {
                            $city = \App\Models\City::find($state);
                            if ($city) {
                                $set('city_name', $city->name);
                            }
                        }
                    }),
                    
                Forms\Components\TextInput::make('city_name')
                    ->label('Miesto pavadinimas')
                    ->required()
                    ->maxLength(50)
                    ->disabled(fn (Forms\Get $get) => !empty($get('city_id')))
                    ->dehydrated(),
                    
                Forms\Components\TextInput::make('code_prefix')
                    ->label('Kodo prefix')
                    ->required()
                    ->maxLength(5)
                    ->helperText('pvz. Kl, K, V, Sl, Maz'),
                    
                Forms\Components\Select::make('delivery_type')
                    ->label('Pristatymo tipas')
                    ->required()
                    ->options([
                        CityCode::DELIVERY_TYPE_DROP_POINT => 'Drop Point',
                        CityCode::DELIVERY_TYPE_UDROP => 'LP EXPRESS',
                        CityCode::DELIVERY_TYPE_ADDRESS => 'Adresas',
                    ])
                    ->unique(
                        ignoreRecord: true,
                        column: 'delivery_type',
                        modifyRuleUsing: fn (Unique $rule, Forms\Get $get) => $rule->where('city_name', $get('city_name'))
                    ),
                    
                Forms\Components\TextInput::make('last_number')
                    ->label('Paskutinis numeris')
                    ->numeric()
                    ->default(0)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('city.name')
                    ->label('Miestas (ID)')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('city_name')
                    ->label('Miesto pavadinimas')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('code_prefix')
                    ->label('Prefix')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('delivery_type')
                    ->label('Pristatymo tipas')
                    ->sortable()
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        CityCode::DELIVERY_TYPE_DROP_POINT => 'info',
                        CityCode::DELIVERY_TYPE_UDROP => 'warning',
                        CityCode::DELIVERY_TYPE_ADDRESS => 'success',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        CityCode::DELIVERY_TYPE_DROP_POINT => 'Drop Point',
                        CityCode::DELIVERY_TYPE_UDROP => 'LP EXPRESS',
                        CityCode::DELIVERY_TYPE_ADDRESS => 'Adresas',
                        default => $state,
                    }),
                    
                Tables\Columns\TextColumn::make('last_number')
                    ->label('Paskutinis numeris')
                    ->sortable()
                    ->alignCenter(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Sukurta')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('delivery_type')
                    ->label('Pristatymo tipas')
                    ->options([
                        CityCode::DELIVERY_TYPE_DROP_POINT => 'Drop Point',
                        CityCode::DELIVERY_TYPE_UDROP => 'LP EXPRESS',
                        CityCode::DELIVERY_TYPE_ADDRESS => 'Adresas',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('city_name')
            ->searchable();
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
            'index' => Pages\ListCityCodes::route('/'),
            'create' => Pages\CreateCityCode::route('/create'),
            'edit' => Pages\EditCityCode::route('/{record}/edit'),
        ];
    }
}
