<?php

namespace App\Filament\Widgets;

use App\Models\BusinessSender;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class NewBusinessSendersWidget extends BaseWidget
{
    protected static ?string $heading = 'Naujausi verslo klientai';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                BusinessSender::query()
                    ->latest('created_at')
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('business_name')->label('Pavadinimas')->searchable(),
                Tables\Columns\TextColumn::make('business_code')->label('Kodas')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('business_phone')->label('Telefonas'),
                Tables\Columns\IconColumn::make('admin_verified')->label('Patvirtintas')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->label('Sukurta')->dateTime()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->actions([])
            ->recordUrl(fn ($record) => route('filament.admin.resources.business-senders.edit', $record));
    }
}


