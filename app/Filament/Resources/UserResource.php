<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components\Fieldset as InfolistFieldset;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Vartotojai';

    protected static ?string $modelLabel = 'Vartotojas';

    protected static ?string $pluralModelLabel = 'Vartotojai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Vardas'),
                Forms\Components\TextInput::make('surname')
                    ->required()
                    ->maxLength(255)
                    ->label('Pavardė'),
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->label('El. paštas'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255)
                    ->label('Telefonas'),
                Forms\Components\TextInput::make('password')
                    ->password()
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (string $context): bool => $context === 'create')
                    ->label('Slaptažodis'),
                Forms\Components\Toggle::make('is_email_verified')
                    ->label('El. paštas patvirtintas'),
                Forms\Components\DateTimePicker::make('expire_at')
                    ->label('Narystės galiojimas'),
                Forms\Components\Toggle::make('banned')
                    ->label('Uždraustas'),
                Forms\Components\Select::make('roles')
                    ->multiple()
                    ->relationship('roles', 'name')
                    ->preload()
                    ->label('Rolės'),
                
                // Vairuotojo duomenys
                Forms\Components\Fieldset::make('Vairuotojo duomenys')
                    ->schema([
                        Forms\Components\TextInput::make('bank_account_number')
                            ->label('Banko sąskaitos numeris (IBAN)')
                            ->maxLength(50)
                            ->placeholder('LT000000000000000000')
                            ->helperText('Įveskite vairuotojo banko sąskaitos numerį mokėjimams')
                            ->reactive(),
                        
                        Forms\Components\Toggle::make('is_blocked')
                            ->label('Blokuotas (negali rezervuoti)')
                            ->helperText('Įjungus blokavimą, vairuotojas negalės rezervuoti naujų užsakymų')
                            ->reactive()
                            ->afterStateUpdated(function ($state, $set) {
                                if ($state) {
                                    // Jei blokuojame, atnaujiname datą
                                    $set('blocked_at', now());
                                }
                            }),
                        
                        Forms\Components\TextInput::make('blocked_count')
                            ->label('Blokavimų skaičius')
                            ->disabled()
                            ->default(0)
                            ->helperText('Automatiškai skaičiuojamas blokavimų skaičius'),
                        
                        Forms\Components\DateTimePicker::make('blocked_at')
                            ->label('Paskutinis blokavimas')
                            ->disabled()
                            ->helperText('Automatiškai užpildoma data'),
                    ])
                    ->relationship('driver')
                    ->visible(fn ($record) => $record && $record->driver),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                TextEntry::make('name')
                    ->label('Vardas'),
                TextEntry::make('surname')
                    ->label('Pavardė'),
                TextEntry::make('email')
                    ->label('El. paštas'),
                TextEntry::make('phone')
                    ->label('Telefonas'),
                TextEntry::make('roles.name')
                    ->label('Rolės')
                    ->badge(),
                InfolistFieldset::make('Vairuotojo duomenys')
                    ->visible(fn ($record) => $record && $record->driver)
                    ->schema([
                        TextEntry::make('driver.bank_account_number')
                            ->label('Banko sąskaitos numeris (IBAN)')
                            ->placeholder('Nenurodyta'),
                        IconEntry::make('driver.is_blocked')
                            ->label('Blokuotas (negali rezervuoti)')
                            ->boolean(),
                        TextEntry::make('driver.blocked_count')
                            ->label('Blokavimų skaičius')
                            ->placeholder('0'),
                        TextEntry::make('driver.blocked_at')
                            ->label('Paskutinis blokavimas')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Vartotojas')
                    ->searchable(['name', 'surname', 'email'])
                    ->sortable()
                    ->formatStateUsing(fn ($record) => $record->name . ' ' . $record->surname)
                    ->description(fn ($record) => $record->email),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable()
                    ->label('Telefonas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('driver.driver_code')
                    ->label('Vairuotojo kodas')
                    ->searchable()
                    ->copyable()
                    ->placeholder('-'),
                Tables\Columns\IconColumn::make('is_email_verified')
                    ->boolean()
                    ->label('El. paštas patvirtintas')
                    ->sortable(),
                Tables\Columns\IconColumn::make('banned')
                    ->boolean()
                    ->label('Uždraustas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->badge()
                    ->label('Rolės'),
                Tables\Columns\IconColumn::make('driver.is_blocked')
                    ->boolean()
                    ->label('Blokuotas (negali rezervuoti)')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('driver.blocked_count')
                    ->label('Blokavimų skaičius')
                    ->sortable()
                    ->toggleable()
                    ->default(0),
                Tables\Columns\TextColumn::make('driver.blocked_at')
                    ->dateTime()
                    ->label('Paskutinis blokavimas')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('driver.bank_account_number')
                    ->label('Banko sąskaita')
                    ->placeholder('Nenurodyta')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                Tables\Filters\TrashedFilter::make(),
                Tables\Filters\SelectFilter::make('roles')
                    ->relationship('roles', 'name')
                    ->label('Rolės')
                    ->multiple()
                    ->searchable(),
                Tables\Filters\TernaryFilter::make('is_email_verified')
                    ->label('El. paštas patvirtintas')
                    ->trueLabel('Patvirtintas')
                    ->falseLabel('Nepatvirtintas')
                    ->placeholder('Visi'),
                Tables\Filters\TernaryFilter::make('banned')
                    ->label('Uždraustas')
                    ->trueLabel('Uždraustas')
                    ->falseLabel('Aktyvus')
                    ->placeholder('Visi'),
                Tables\Filters\Filter::make('blocked_drivers')
                    ->label('Blokuoti vairuotojai')
                    ->query(fn (Builder $query) => $query->whereHas('driver', fn ($q) => $q->where('is_blocked', true)))
                    ->toggle(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('unblock')
                    ->label('Atblokuoti')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->visible(fn ($record) => $record->driver && $record->driver->is_blocked)
                    ->requiresConfirmation()
                    ->modalHeading('Atblokuoti vairuotoją')
                    ->modalDescription('Ar tikrai norite atblokuoti šį vairuotoją? Jis galės vėl rezervuoti užsakymus.')
                    ->modalSubmitActionLabel('Taip, atblokuoti')
                    ->action(function ($record) {
                        if ($record->driver) {
                            $record->driver->is_blocked = false;
                            $record->driver->save();
                            
                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Vairuotojas atblokuotas')
                                ->body("{$record->name} {$record->surname} gali vėl rezervuoti užsakymus.")
                                ->send();
                        }
                    }),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    Tables\Actions\ForceDeleteBulkAction::make(),
                    Tables\Actions\RestoreBulkAction::make(),
                    Tables\Actions\BulkAction::make('unblock_drivers')
                        ->label('Atblokuoti vairuotojus')
                        ->icon('heroicon-o-lock-open')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($records) {
                            $count = 0;
                            foreach ($records as $user) {
                                if ($user->driver && $user->driver->is_blocked) {
                                    $user->driver->is_blocked = false;
                                    $user->driver->save();
                                    $count++;
                                }
                            }
                            
                            \Filament\Notifications\Notification::make()
                                ->success()
                                ->title('Vairuotojai atblokuoti')
                                ->body("Atblokuota {$count} vairuotojų.")
                                ->send();
                        }),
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
            'index' => Pages\ListUsers::route('/'),
            // 'create' => Pages\CreateUser::route('/create'), // Išjungta vartotojų kūrimo puslapis
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
} 