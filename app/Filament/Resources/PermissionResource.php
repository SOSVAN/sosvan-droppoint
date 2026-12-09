<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PermissionResource\Pages;
use App\Filament\Resources\PermissionResource\RelationManagers;
use Spatie\Permission\Models\Permission;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\CheckboxList;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Filters\Filter;

class PermissionResource extends Resource
{
    protected static ?string $model = Permission::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';
    
    protected static ?string $navigationLabel = 'Teisės';
    
    protected static ?string $modelLabel = 'Teisė';
    
    protected static ?string $pluralModelLabel = 'Teisės';
    
    protected static ?string $navigationGroup = 'Vartotojų valdymas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Teisės informacija')
                    ->schema([
                        TextInput::make('name')
                            ->label('Teisės pavadinimas')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('pvz: create-users, edit-orders'),
                        
                        TextInput::make('guard_name')
                            ->label('Apsaugos pavadinimas')
                            ->default('web')
                            ->required()
                            ->maxLength(255),
                    ]),
                
                Section::make('Rolės su šia teise')
                    ->schema([
                        CheckboxList::make('roles')
                            ->label('Priskirti roles')
                            ->relationship('roles', 'name')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->name)
                            ->columns(2)
                            ->searchable(),
                    ])
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Teisės pavadinimas')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                
                TextColumn::make('guard_name')
                    ->label('Apsauga')
                    ->badge()
                    ->color('secondary'),
                
                TextColumn::make('roles_count')
                    ->label('Rolių skaičius')
                    ->counts('roles')
                    ->badge()
                    ->color('success'),
                
                TextColumn::make('created_at')
                    ->label('Sukurta')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
                
                TextColumn::make('updated_at')
                    ->label('Atnaujinta')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->filters([
                Filter::make('created_at')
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
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Redaguoti'),
                
                Tables\Actions\DeleteAction::make()
                    ->label('Ištrinti'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Ištrinti pasirinktas'),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListPermissions::route('/'),
            'create' => Pages\CreatePermission::route('/create'),
            'edit' => Pages\EditPermission::route('/{record}/edit'),
        ];
    }
    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount('roles');
    }
}
