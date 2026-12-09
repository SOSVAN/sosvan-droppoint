<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverPaymentResource\Pages;
use App\Models\Driver;
use Filament\Resources\Resource;

class DriverPaymentResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-euro';

    protected static ?string $navigationLabel = 'Vairuotojų mokėjimai';

    protected static ?string $modelLabel = 'Vairuotojų mokėjimas';

    protected static ?string $pluralModelLabel = 'Vairuotojų mokėjimai';

    protected static ?int $navigationSort = 11;

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDriverPayments::route('/'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }
}
