<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RoleResource\Pages;
use App\Filament\Resources\RoleResource\RelationManagers;
use Spatie\Permission\Models\Role;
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
use Filament\Tables\Actions\Action;
use Spatie\Permission\Models\Permission;

class RoleResource extends Resource
{
    protected static ?string $model = Role::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';
    
    protected static ?string $navigationLabel = 'Rolės';
    
    protected static ?string $modelLabel = 'Rolė';
    
    protected static ?string $pluralModelLabel = 'Rolės';
    
    protected static ?string $navigationGroup = 'Vartotojų valdymas';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Rolės informacija')
                    ->schema([
                        TextInput::make('name')
                            ->label('Rolės pavadinimas')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('pvz: Admin, Driver, Sender'),
                        
                        TextInput::make('guard_name')
                            ->label('Apsaugos pavadinimas')
                            ->default('web')
                            ->required()
                            ->maxLength(255),
                    ]),
                
                Section::make('Teisės')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('Priskirti teises')
                            ->relationship('permissions', 'name')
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
                    ->label('Rolės pavadinimas')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                
                TextColumn::make('guard_name')
                    ->label('Apsauga')
                    ->badge()
                    ->color('secondary'),
                
                TextColumn::make('permissions_count')
                    ->label('Teisių skaičius')
                    ->counts('permissions')
                    ->badge()
                    ->color('success'),
                
                TextColumn::make('users_count')
                    ->label('Vartotojų skaičius')
                    ->counts('users')
                    ->badge()
                    ->color('info'),
                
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
                    ->label('Ištrinti')
                    ->visible(fn (Role $record) => !in_array($record->name, ['Admin', 'Super Admin'])),
                
                Action::make('duplicate')
                    ->label('Kopijuoti')
                    ->icon('heroicon-o-document-duplicate')
                    ->color('warning')
                    ->action(function (Role $record) {
                        $newRole = $record->replicate();
                        $newRole->name = $record->name . ' (kopija)';
                        $newRole->save();
                        
                        // Copy permissions
                        $newRole->syncPermissions($record->permissions);
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Kopijuoti rolę')
                    ->modalDescription('Ar tikrai norite sukurti šios rolės kopiją?')
                    ->modalSubmitActionLabel('Taip, kopijuoti'),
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
            'index' => Pages\ListRoles::route('/'),
            'create' => Pages\CreateRole::route('/create'),
            'edit' => Pages\EditRole::route('/{record}/edit'),
        ];
    }
    
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withCount(['permissions', 'users']);
    }
}
