<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessSenderResource\Pages;
use App\Models\BusinessSender;
use Filament\Forms;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Enums\ActionsPosition;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema;

class BusinessSenderResource extends Resource
{
    protected static ?string $model = BusinessSender::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';

    protected static ?string $navigationLabel = 'Verslo siuntėjai';

    protected static ?string $modelLabel = 'Verslo siuntėjas';

    protected static ?string $pluralModelLabel = 'Verslo siuntėjai';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Vartotojo informacija')
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'email')
                            ->label('Vartotojas')
                            ->required()
                            ->searchable(),
                    ]),

                Section::make('Verslo informacija')
                    ->schema([
                        TextInput::make('business_name')
                            ->label('Verslo pavadinimas')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('business_code')
                            ->label('Verslo kodas')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true),

                        TextInput::make('business_phone')
                            ->label('Verslo telefonas')
                            ->required()
                            ->maxLength(20),

                        TextInput::make('business_address')
                            ->label('Verslo adresas')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('business_city')
                            ->label('Verslo miestas')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('business_zip_code')
                            ->label('Pašto kodas')
                            ->required()
                            ->maxLength(20),

                        TextInput::make('vat_number')
                            ->label('PVM kodas')
                            ->maxLength(50),
                    ]),

                Section::make('Sistemos nustatymai')
                    ->schema([
                        Toggle::make('is_active')
                            ->label('Aktyvus')
                            ->default(true),

                        Toggle::make('admin_verified')
                            ->label('Patvirtintas administratoriaus')
                            ->default(false),

                        Toggle::make('monthly_billing_enabled')
                            ->label('Mėnesinis atsiskaitymas')
                            ->helperText('Jei įjungta, užsakymai kuriami be momentinio apmokėjimo ir kaupiami mėnesinėje sąskaitoje.')
                            ->default(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ToggleColumn::make('monthly_billing_enabled')
                    ->label('Mėn. sąskaita')
                    ->sortable(),

                TextColumn::make('business_name')
                    ->label('Verslo pavadinimas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('user.name')
                    ->label('Vartotojas')
                    ->formatStateUsing(fn (BusinessSender $record): string =>
                        $record->user->name . ' ' . $record->user->surname . ' (' . $record->user->email . ')'
                    )
                    ->searchable()
                    ->sortable(),

                TextColumn::make('business_city')
                    ->label('Miestas')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('is_active')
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

                TextColumn::make('admin_verified')
                    ->label('Patvirtintas')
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

            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Redaguoti'),

                Tables\Actions\ViewAction::make()
                    ->label('Peržiūrėti')
                    ->icon('heroicon-o-eye'),

                Action::make('businessInvoices')
                    ->label('Sąskaitos ir užsakymai')
                    ->icon('heroicon-o-document-text')
                    ->color('gray')
                    ->url(fn (BusinessSender $record): string => BusinessSenderResource::getUrl('billing', [
                        'record' => $record,
                    ])),

                Action::make('approve')
                    ->label('Patvirtinti')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (BusinessSender $record): bool => ! (bool) $record->admin_verified)
                    ->action(function (BusinessSender $record): void {
                        $record->admin_verified = true;

                        if (Schema::hasColumn($record->getTable(), 'admin_verified_at')) {
                            $record->admin_verified_at = now();
                        }

                        $record->save();
                    }),
            ], position: ActionsPosition::BeforeColumns)
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinessSenders::route('/'),
            'create' => Pages\CreateBusinessSender::route('/create'),
            'view' => Pages\ViewBusinessSender::route('/{record}'),
            'billing' => Pages\ManageBusinessSenderBilling::route('/{record}/billing'),
            'edit' => Pages\EditBusinessSender::route('/{record}/edit'),
        ];
    }
}
