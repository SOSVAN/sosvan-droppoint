<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DropPointResource\Pages;
use App\Models\DropPoint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DropPointResource extends Resource
{
    protected static ?string $model = DropPoint::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Drop Point';

    protected static ?string $modelLabel = 'Drop Point';

    protected static ?string $pluralModelLabel = 'Drop Points';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->options(function () {
                        return \App\Models\User::whereNotNull('name')
                            ->get()
                            ->mapWithKeys(function ($user) {
                                return [$user->id => $user->name . ' (' . $user->email . ')'];
                            });
                    })
                    ->required()
                    ->searchable()
                    ->getSearchResultsUsing(function (string $search) {
                        if (strlen($search) < 2) {
                            return [];
                        }
                        return \App\Models\User::where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->limit(50)
                            ->get()
                            ->mapWithKeys(function ($user) {
                                return [$user->id => $user->name . ' (' . $user->email . ')'];
                            });
                    })
                    ->getOptionLabelUsing(function ($value) {
                        $user = \App\Models\User::find($value);
                        return $user ? $user->name . ' (' . $user->email . ')' : '';
                    })
                    ->searchPrompt('Įveskite mažiausiai 2 simbolius...')
                    ->noSearchResultsMessage('Nerasta vartotojų. Ieškokite pagal vardą/pavardę arba email.')
                    ->label('Vartotojas')
                    ->helperText('Galite ieškoti pagal vardą, pavardę arba email adresą'),
                Forms\Components\Select::make('type')
                    ->options([
                        'drop_point' => 'Drop Point',
                        'udrop' => 'LP EXPRESS'
                    ])
                    ->required()
                    ->default('drop_point')
                    ->label('Tipas')
                    ->helperText('Pasirinkite drop point tipą'),
                Forms\Components\Select::make('city')
                    ->relationship('cityRelation', 'name')
                    ->required()
                    ->searchable()
                    ->label('Miestas'),
                Forms\Components\TextInput::make('address')
                    ->required()
                    ->maxLength(255)
                    ->label('Adresas'),
                Forms\Components\TextInput::make('zip_code')
                    ->required()
                    ->maxLength(10)
                    ->label('Pašto kodas'),
                Forms\Components\TextInput::make('drop_point_code')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('Drop Point kodas'),
                Forms\Components\Section::make('Koordinatės')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('coordinates.latitude')
                                    ->label('Platuma')
                                    ->numeric()
                                    ->step(0.0000001)
                                    ->placeholder('55.6768533')
                                    ->helperText('Įveskite platuma (latitude) koordinatę'),
                                Forms\Components\TextInput::make('coordinates.longitude')
                                    ->label('Ilguma')
                                    ->numeric()
                                    ->step(0.0000001)
                                    ->placeholder('21.1532656')
                                    ->helperText('Įveskite ilguma (longitude) koordinatę'),
                            ]),
                    ]),
                Forms\Components\Section::make('Darbo valandos')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                // Pirmadienis - Penktadienis
                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Placeholder::make('mondayFridayLabel')
                                            ->label('')
                                            ->content('Pirmadienis - Penktadienis'),
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TimePicker::make('work_hours.mondayFriday.from')
                                                    ->label('Nuo')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('09:00')
                                                    ->disabled(fn ($get) => $get('work_hours.mondayFriday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\TimePicker::make('work_hours.mondayFriday.to')
                                                    ->label('Iki')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('18:00')
                                                    ->disabled(fn ($get) => $get('work_hours.mondayFriday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\Toggle::make('work_hours.mondayFriday.closed')
                                                    ->label('Nedirba')
                                                    ->inline(false)
                                                    ->live()
                                                    ->default(false),
                                            ]),
                                    ])
                                    ->columnSpan(1),
                                
                                // Šeštadienis
                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Placeholder::make('saturdayLabel')
                                            ->label('')
                                            ->content('Šeštadienis'),
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TimePicker::make('work_hours.saturday.from')
                                                    ->label('Nuo')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('10:00')
                                                    ->disabled(fn ($get) => $get('work_hours.saturday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\TimePicker::make('work_hours.saturday.to')
                                                    ->label('Iki')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('16:00')
                                                    ->disabled(fn ($get) => $get('work_hours.saturday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\Toggle::make('work_hours.saturday.closed')
                                                    ->label('Nedirba')
                                                    ->inline(false)
                                                    ->live()
                                                    ->default(false),
                                            ]),
                                    ])
                                    ->columnSpan(1),
                            ]),
                        Forms\Components\Grid::make(1)
                            ->schema([
                                // Sekmadienis
                                Forms\Components\Group::make()
                                    ->schema([
                                        Forms\Components\Placeholder::make('sundayLabel')
                                            ->label('')
                                            ->content('Sekmadienis'),
                                        Forms\Components\Grid::make(3)
                                            ->schema([
                                                Forms\Components\TimePicker::make('work_hours.sunday.from')
                                                    ->label('Nuo')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('10:00')
                                                    ->disabled(fn ($get) => $get('work_hours.sunday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\TimePicker::make('work_hours.sunday.to')
                                                    ->label('Iki')
                                                    ->seconds(false)
                                                    ->displayFormat('H:i')
                                                    ->default('16:00')
                                                    ->disabled(fn ($get) => $get('work_hours.sunday.closed'))
                                                    ->dehydrated(),
                                                Forms\Components\Toggle::make('work_hours.sunday.closed')
                                                    ->label('Nedirba')
                                                    ->inline(false)
                                                    ->live()
                                                    ->default(true),
                                            ]),
                                    ]),
                            ]),
                    ])
                    ->collapsible()
                    ->collapsed(),
                Forms\Components\Toggle::make('is_active')
                    ->required()
                    ->label('Aktyvus'),
                Forms\Components\TextInput::make('receiver_collects_package_count')
                    ->numeric()
                    ->default(0)
                    ->label('Gavėjas paima siuntą skaičius'),
                Forms\Components\TextInput::make('sender_hands_over_package_count')
                    ->numeric()
                    ->default(0)
                    ->label('Siuntėjas perduoda siuntą skaičius'),
                Forms\Components\TextInput::make('carrier_picks_up_package_count')
                    ->numeric()
                    ->default(0)
                    ->label('Vežėjas paima siuntą skaičius'),
                Forms\Components\TextInput::make('carrier_delivers_package_count')
                    ->numeric()
                    ->default(0)
                    ->label('Vežėjas pristato siuntą skaičius'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->searchable(['users.name', 'users.surname', 'users.email'])
                    ->label('Vartotojas')
                    ->description(fn ($record) => $record->user?->email ?? 'N/A')
                    ->sortable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Tipas')
                    ->formatStateUsing(function ($state) {
                        return match($state) {
                            'drop_point' => 'Drop Point',
                            'udrop' => 'LP EXPRESS',
                            default => $state
                        };
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('cityRelation.name')
                    ->searchable()
                    ->label('Miestas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('address')
                    ->searchable()
                    ->label('Adresas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('zip_code')
                    ->searchable()
                    ->label('Pašto kodas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('drop_point_code')
                    ->searchable()
                    ->label('Drop Point kodas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('coordinates.latitude')
                    ->label('Platuma')
                    ->formatStateUsing(function ($state) {
                        return $state ?? 'Nenurodyta';
                    }),
                Tables\Columns\TextColumn::make('coordinates.longitude')
                    ->label('Ilguma')
                    ->formatStateUsing(function ($state) {
                        return $state ?? 'Nenurodyta';
                    }),
                Tables\Columns\TextColumn::make('work_hours')
                    ->label('Darbo valandos')
                    ->formatStateUsing(function ($state) {
                        if (is_array($state)) {
                            $hours = [];
                            if (isset($state['mondayFriday'])) {
                                $hours[] = "P-P: {$state['mondayFriday']}";
                            }
                            if (isset($state['saturday'])) {
                                $hours[] = "Š: {$state['saturday']}";
                            }
                            if (isset($state['sunday'])) {
                                $hours[] = "S: {$state['sunday']}";
                            }
                            return implode(' | ', $hours);
                        }
                        return 'Nenurodyta';
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label('Aktyvus')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Sukurta'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Atnaujinta'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('is_active')
                    ->options([
                        '1' => 'Aktyvus',
                        '0' => 'Neaktyvus',
                    ])
                    ->label('Statusas'),
                Tables\Filters\SelectFilter::make('type')
                    ->options([
                        'drop_point' => 'Drop Point',
                        'udrop' => 'LP EXPRESS',
                    ])
                    ->label('Tipas'),
                Tables\Filters\SelectFilter::make('city')
                    ->relationship('cityRelation', 'name')
                    ->label('Miestas')
                    ->searchable(),
                Tables\Filters\SelectFilter::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Vartotojas')
                    ->searchable()
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->name . ' (' . $record->email . ')'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListDropPoints::route('/'),
            'create' => Pages\CreateDropPoint::route('/create'),
            'view' => Pages\ViewDropPoint::route('/{record}'),
            'edit' => Pages\EditDropPoint::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['user', 'cityRelation'])
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
} 