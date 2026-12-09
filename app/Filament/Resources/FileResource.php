<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FileResource\Pages;
use App\Filament\Resources\FileResource\RelationManagers;
use App\Models\File;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class FileResource extends Resource
{
    protected static ?string $model = File::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationLabel = 'Failai';

    protected static ?string $modelLabel = 'Failas';

    protected static ?string $pluralModelLabel = 'Failai';

    protected static ?string $navigationGroup = 'Sistemos valdymas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Šiam resursui nenaudojame formos – leidžiame tik trynimą per sąrašą.
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->paginated([10, 20, 50, 100])
            ->defaultPaginationPageOption(10)
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('model_type')
                    ->label('Modelio tipas')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('model_id')
                    ->label('Modelio ID')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('images')
                    ->label('Failai')
                    ->wrap()
                    ->formatStateUsing(function ($state) {
                        $decoded = json_decode($state, true);
                        if (is_array($decoded)) {
                            return implode(', ', $decoded);
                        }
                        return (string) $state;
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Sukurta')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('model_type')
                    ->label('Modelis')
                    ->options(
                        File::query()
                            ->select('model_type')
                            ->distinct()
                            ->pluck('model_type', 'model_type')
                            ->toArray()
                    ),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Ištrinti')
                    ->requiresConfirmation()
                    ->modalHeading('Ištrinti failo įrašą')
                    ->modalDescription('Ar tikrai norite ištrinti šį failo įrašą? Failai diske nebus pašalinami automatiškai.')
                    ->modalSubmitActionLabel('Taip, ištrinti'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Ištrinti pasirinktus')
                        ->requiresConfirmation()
                        ->modalHeading('Ištrinti pasirinktus failų įrašus')
                        ->modalDescription('Ar tikrai norite ištrinti pasirinktus failų įrašus?'),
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
            'index' => Pages\ListFiles::route('/'),
        ];
    }
}
