<?php

namespace App\Filament\Resources\BusinessSenderResource\Pages;

use App\Filament\Resources\BusinessInvoiceResource;
use App\Filament\Resources\BusinessSenderResource;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Tables\Table;

class ManageBusinessSenderBilling extends ManageRelatedRecords
{
    protected static string $resource = BusinessSenderResource::class;

    protected static string $relationship = 'businessInvoices';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function canAccess(array $parameters = []): bool
    {
        return (bool) ($parameters['record'] ?? null);
    }

    public function getTitle(): string
    {
        return 'Sąskaitos ir užsakymai: ' . $this->getRecord()->business_name;
    }

    public function getHeading(): string
    {
        return 'Sąskaitos ir užsakymai';
    }

    public function getSubheading(): ?string
    {
        return $this->getRecord()->business_name;
    }

    public function table(Table $table): Table
    {
        return BusinessInvoiceResource::configureInvoiceTable(
            $table,
            showBusinessSender: false,
            showBusinessSenderFilter: false,
        )
            ->heading('Mėnesinės sąskaitos')
            ->description('Čia matomos tik šio verslo siuntėjo mėnesinės sąskaitos. Paspauskite „Užsakymai“, kad drawer lange matytumėte sąskaitos siuntas.');
    }
}
