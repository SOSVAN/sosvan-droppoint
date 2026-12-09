<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class NewUsersWidget extends BaseWidget
{
    protected static ?string $heading = 'Naujausi vartotojai';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                User::query()->latest('created_at')->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Vardas'),
                Tables\Columns\TextColumn::make('surname')->label('Pavardė')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('email')->label('El. paštas')->searchable(),
                Tables\Columns\TextColumn::make('phone')->label('Tel.'),
                Tables\Columns\TextColumn::make('created_at')->label('Sukurta')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([])
            ->recordUrl(fn ($record) => route('filament.admin.resources.users.view', $record));
    }
}


