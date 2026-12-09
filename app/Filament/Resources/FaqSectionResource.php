<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqSectionResource\Pages;
use App\Models\FaqSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FaqSectionResource extends Resource
{
    protected static ?string $model = FaqSection::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static ?string $navigationLabel = 'DUK Skyriai';

    protected static ?string $modelLabel = 'DUK Skyrius';

    protected static ?string $pluralModelLabel = 'DUK Skyriai';

    protected static ?string $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pavadinimas visomis kalbomis')
                    ->schema([
                        Forms\Components\TextInput::make('name.lt')
                            ->required()
                            ->maxLength(255)
                            ->label('Pavadinimas (LT)'),
                        Forms\Components\TextInput::make('name.en')
                            ->maxLength(255)
                            ->label('Pavadinimas (EN)'),
                        Forms\Components\TextInput::make('name.ru')
                            ->maxLength(255)
                            ->label('Pavadinimas (RU)'),
                    ])->columns(1),
                
                Forms\Components\Section::make('Nustatymai')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'ACTIVE' => 'Aktyvus',
                                'DISABLED' => 'Neaktyvus',
                            ])
                            ->required()
                            ->default('ACTIVE')
                            ->label('Statusas'),
                        Forms\Components\TextInput::make('position')
                            ->numeric()
                            ->label('Pozicija')
                            ->helperText('Numeris rūšiavimui. Mažesnis numeris - aukščiau sąraše.'),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Pavadinimas')
                    ->state(function ($record) {
                        return $record->getNameLt();
                    })
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(function ($record) {
                        return $record->getNameLt();
                    }),
                Tables\Columns\BadgeColumn::make('status')
                    ->colors([
                        'success' => 'ACTIVE',
                        'danger' => 'DISABLED',
                    ])
                    ->label('Statusas')
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Pozicija')
                    ->sortable(),
                Tables\Columns\TextColumn::make('faq_items_count')
                    ->label('Klausimų kiekis')
                    ->state(function ($record) {
                        return $record->faqItems()->count();
                    })
                    ->badge()
                    ->color('info'),
                Tables\Columns\TextColumn::make('active_faq_items_count')
                    ->label('Aktyvių klausimų')
                    ->state(function ($record) {
                        return $record->activeFaqItems()->count();
                    })
                    ->badge()
                    ->color('success'),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Sukurta'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'ACTIVE' => 'Aktyvus',
                        'DISABLED' => 'Neaktyvus',
                    ])
                    ->label('Statusas'),
                Tables\Filters\Filter::make('has_questions')
                    ->query(fn (Builder $query): Builder => $query->has('faqItems'))
                    ->label('Turi klausimų'),
                Tables\Filters\Filter::make('no_questions')
                    ->query(fn (Builder $query): Builder => $query->doesntHave('faqItems'))
                    ->label('Neturi klausimų'),
                Tables\Filters\Filter::make('has_active_questions')
                    ->query(fn (Builder $query): Builder => $query->whereHas('faqItems', function ($q) {
                        $q->where('status', 'ACTIVE');
                    }))
                    ->label('Turi aktyvių klausimų'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->requiresConfirmation()
                    ->modalHeading('Ištrinti DUK skyrių?')
                    ->modalDescription(function ($record) {
                        $questionsCount = $record->faqItems()->count();
                        if ($questionsCount > 0) {
                            return "DĖMESIO! Šis skyrius turi {$questionsCount} klausimų. Ištrinus skyrių, visi klausimai taip pat bus ištrinti!";
                        }
                        return 'Ar tikrai norite ištrinti šį DUK skyrių?';
                    })
                    ->modalSubmitActionLabel('Taip, ištrinti')
                    ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->requiresConfirmation()
                        ->modalHeading('Ištrinti pasirinktus DUK skyrius?')
                        ->modalDescription('DĖMESIO! Visi pasirinktų skyrių klausimai taip pat bus ištrinti!')
                        ->modalSubmitActionLabel('Taip, ištrinti visus')
                        ->color('danger'),
                ]),
            ])
            ->defaultSort('position');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFaqSections::route('/'),
            'create' => Pages\CreateFaqSection::route('/create'),
            'view' => Pages\ViewFaqSection::route('/{record}'),
            'edit' => Pages\EditFaqSection::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
} 