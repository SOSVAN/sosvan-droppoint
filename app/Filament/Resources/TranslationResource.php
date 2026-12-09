<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TranslationResource\Pages;
use App\Models\Translation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Actions\BulkAction;
use Illuminate\Support\Collection;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class TranslationResource extends Resource
{
    protected static ?string $model = Translation::class;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static ?string $navigationLabel = 'Vertimai';

    protected static ?string $modelLabel = 'Vertimas';

    protected static ?string $pluralModelLabel = 'Vertimai';

    protected static ?string $navigationGroup = 'Sistema';

    protected static ?int $navigationSort = 10;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Vertimo informacija')
                    ->schema([
                        Select::make('locale')
                            ->options([
                                'lt' => 'Lietuvių',
                                'en' => 'English',
                                'ru' => 'Русский',
                            ])
                            ->required()
                            ->searchable()
                            ->label('Kalba'),
                        
                        Select::make('group')
                            ->options([
                                'frontend' => 'Frontend',
                                'auth' => 'Autentifikacija',
                                'validation' => 'Validacija',
                                'passwords' => 'Slaptažodžiai',
                                'pagination' => 'Puslapiavimas',
                            ])
                            ->required()
                            ->searchable()
                            ->label('Grupė'),
                        
                        TextInput::make('key')
                            ->required()
                            ->maxLength(255)
                            ->label('Raktas')
                            ->helperText('Vertimo raktas, pvz.: login, register, name'),
                        
                        Textarea::make('value')
                            ->required()
                            ->maxLength(65535)
                            ->label('Vertimas')
                            ->helperText('Tekstas nurodytoje kalboje'),
                        
                        Toggle::make('status')
                            ->label('Aktyvus')
                            ->default(1)
                            ->helperText('Ar vertimas aktyvus'),
                    ])
                    ->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('locale')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'lt' => 'success',
                        'en' => 'info',
                        'ru' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'lt' => 'LT',
                        'en' => 'EN',
                        'ru' => 'RU',
                        default => $state,
                    })
                    ->searchable()
                    ->sortable()
                    ->label('Kalba'),
                
                Tables\Columns\TextColumn::make('group')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable()
                    ->label('Grupė'),
                
                Tables\Columns\TextColumn::make('key')
                    ->searchable()
                    ->sortable()
                    ->label('Raktas')
                    ->limit(30),
                
                Tables\Columns\TextColumn::make('value')
                    ->searchable()
                    ->sortable()
                    ->label('Vertimas')
                    ->limit(50)
                    ->wrap(),
                
                Tables\Columns\IconColumn::make('status')
                    ->boolean()
                    ->label('Aktyvus')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime('Y-m-d H:i:s')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->label('Atnaujinta'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('locale')
                    ->options([
                        'lt' => 'Lietuvių',
                        'en' => 'English',
                        'ru' => 'Русский',
                    ])
                    ->label('Kalba'),
                
                Tables\Filters\SelectFilter::make('group')
                    ->options([
                        'frontend' => 'Frontend',
                        'auth' => 'Autentifikacija',
                        'validation' => 'Validacija',
                        'passwords' => 'Slaptažodžiai',
                        'pagination' => 'Puslapiavimas',
                    ])
                    ->label('Grupė'),
                
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Aktyvus')
                    ->placeholder('Visi')
                    ->trueLabel('Aktyvūs')
                    ->falseLabel('Neaktyvūs'),
                
                Tables\Filters\Filter::make('search')
                    ->form([
                        TextInput::make('search')
                            ->label('Paieška')
                            ->placeholder('Ieškoti pagal raktą ar vertimą...')
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['search'],
                                fn (Builder $query, $search): Builder => $query
                                    ->where('key', 'like', "%{$search}%")
                                    ->orWhere('value', 'like', "%{$search}%")
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        
                        if ($data['search'] ?? null) {
                            $indicators['search'] = 'Paieška: ' . $data['search'];
                        }
                        
                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                    
                    BulkAction::make('export')
                        ->label('Eksportuoti')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $translations = $records->map(function ($record) {
                                return [
                                    'id' => $record->id,
                                    'status' => $record->status,
                                    'locale' => $record->locale,
                                    'group' => $record->group,
                                    'key' => $record->key,
                                    'value' => $record->value,
                                    'created_at' => $record->created_at,
                                    'updated_at' => $record->updated_at,
                                ];
                            })->toArray();
                            
                            $filename = 'translations_export_' . date('Y-m-d_H-i-s') . '.json';
                            $filepath = storage_path('app/public/' . $filename);
                            
                            file_put_contents($filepath, json_encode($translations, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
                            
                            return response()->download($filepath)->deleteFileAfterSend();
                        }),
                    
                    BulkAction::make('update_status')
                        ->label('Atnaujinti statusą')
                        ->icon('heroicon-o-check-circle')
                        ->form([
                            Toggle::make('status')
                                ->label('Aktyvus')
                                ->default(true),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $records->each(function ($record) use ($data) {
                                $record->update(['status' => $data['status'] ? 1 : 0]);
                            });
                            
                            Notification::make()
                                ->title('Statusas atnaujintas')
                                ->body('Pasirinktų vertimų statusas sėkmingai atnaujintas')
                                ->success()
                                ->send();
                        }),
                    
                    BulkAction::make('duplicate_to_languages')
                        ->label('Dublikuoti į kitas kalbas')
                        ->icon('heroicon-o-document-duplicate')
                        ->form([
                            Select::make('target_locales')
                                ->label('Tikslinės kalbos')
                                ->options([
                                    'lt' => 'Lietuvių',
                                    'en' => 'English',
                                    'ru' => 'Русский',
                                ])
                                ->multiple()
                                ->required()
                                ->helperText('Pasirinkite kalbas, į kurias dublikuoti vertimus'),
                        ])
                        ->action(function (Collection $records, array $data): void {
                            $duplicated = 0;
                            
                            foreach ($records as $record) {
                                foreach ($data['target_locales'] as $targetLocale) {
                                    if ($record->locale !== $targetLocale) {
                                        // Patikrinti ar jau egzistuoja
                                        $existing = Translation::where('locale', $targetLocale)
                                            ->where('group', $record->group)
                                            ->where('key', $record->key)
                                            ->first();
                                        
                                        if (!$existing) {
                                            Translation::create([
                                                'locale' => $targetLocale,
                                                'group' => $record->group,
                                                'key' => $record->key,
                                                'value' => $record->value,
                                                'status' => $record->status,
                                            ]);
                                            $duplicated++;
                                        }
                                    }
                                }
                            }
                            
                            Notification::make()
                                ->title('Dubliavimas sėkmingas')
                                ->body("Sukurta {$duplicated} naujų vertimų")
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->defaultSort('updated_at', 'desc')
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
            'index' => Pages\ListTranslations::route('/'),
            'create' => Pages\CreateTranslation::route('/create'),
            'view' => Pages\ViewTranslation::route('/{record}'),
            'edit' => Pages\EditTranslation::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery();
    }
} 