<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqItemResource\Pages;
use App\Models\FaqItem;
use App\Models\FaqSection;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FaqItemResource extends Resource
{
    protected static ?string $model = FaqItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?string $navigationLabel = 'DUK Klausimai';

    protected static ?string $modelLabel = 'DUK Klausimas';

    protected static ?string $pluralModelLabel = 'DUK Klausimai';

    protected static ?string $navigationGroup = 'CMS';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Pagrindinis')
                    ->schema([
                        Forms\Components\Select::make('faq_section_id')
                            ->relationship('faqSection', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->getNameLt())
                            ->required()
                            ->searchable()
                            ->preload()
                            ->label('DUK Skyrius'),
                    ]),

                Forms\Components\Section::make('Klausimas visomis kalbomis')
                    ->schema([
                        Forms\Components\TextInput::make('name.lt')
                            ->required()
                            ->maxLength(255)
                            ->label('Klausimas (LT)'),
                        Forms\Components\TextInput::make('name.en')
                            ->maxLength(255)
                            ->label('Klausimas (EN)'),
                        Forms\Components\TextInput::make('name.ru')
                            ->maxLength(255)
                            ->label('Klausimas (RU)'),
                    ])->columns(1),

                Forms\Components\Section::make('Atsakymas visomis kalbomis')
                    ->schema([
                        Forms\Components\RichEditor::make('description.lt')
                            ->required()
                            ->label('Atsakymas (LT)')
                            ->columnSpanFull()
                            ->disableToolbarButtons(['attachFiles']),
                        Forms\Components\RichEditor::make('description.en')
                            ->label('Atsakymas (EN)')
                            ->columnSpanFull()
                            ->disableToolbarButtons(['attachFiles']),
                        Forms\Components\RichEditor::make('description.ru')
                            ->label('Atsakymas (RU)')
                            ->columnSpanFull()
                            ->disableToolbarButtons(['attachFiles']),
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
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Rodyti pagrindiniame puslapyje')
                            ->default(false),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('faqSection.name')
                    ->label('Skyrius')
                    ->state(function ($record) {
                        return $record->faqSection?->getNameLt() ?? 'N/A';
                    })
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(function ($record) {
                        return $record->faqSection?->getNameLt() ?? 'N/A';
                    }),
                Tables\Columns\TextColumn::make('name')
                    ->label('Klausimas')
                    ->state(function ($record) {
                        return $record->getNameLt();
                    })
                    ->searchable()
                    ->limit(60)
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
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Pagrindiniame puslapyje')
                    ->sortable(),
                Tables\Columns\TextColumn::make('position')
                    ->label('Pozicija')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Sukurta'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('faq_section_id')
                    ->relationship('faqSection', 'id')
                    ->getOptionLabelFromRecordUsing(fn ($record) => $record->getNameLt())
                    ->label('Skyrius')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'ACTIVE' => 'Aktyvus',
                        'DISABLED' => 'Neaktyvus',
                    ])
                    ->label('Statusas'),
                Tables\Filters\TernaryFilter::make('is_featured')
                    ->label('Pagrindiniame puslapyje')
                    ->trueLabel('Rodyti')
                    ->falseLabel('Nerodyti')
                    ->placeholder('Visi'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('Sukurta nuo'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Sukurta iki'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    })
                    ->label('Sukūrimo data'),
                Tables\Filters\Filter::make('only_active_sections')
                    ->query(fn (Builder $query): Builder => $query->whereHas('faqSection', function ($q) {
                        $q->where('status', 'ACTIVE');
                    }))
                    ->label('Tik aktyvių skyrių klausimai'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('position');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFaqItems::route('/'),
            'create' => Pages\CreateFaqItem::route('/create'),
            'view' => Pages\ViewFaqItem::route('/{record}'),
            'edit' => Pages\EditFaqItem::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['faqSection']);
    }
} 