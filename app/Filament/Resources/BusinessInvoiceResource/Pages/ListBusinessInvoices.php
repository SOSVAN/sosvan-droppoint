<?php

namespace App\Filament\Resources\BusinessInvoiceResource\Pages;

use App\Filament\Resources\BusinessInvoiceResource;
use Filament\Resources\Pages\ListRecords;

class ListBusinessInvoices extends ListRecords
{
    protected static string $resource = BusinessInvoiceResource::class;

    public function getTitle(): string
    {
        return 'Mėnesinės sąskaitos';
    }

    public function getHeading(): string
    {
        return 'Mėnesinės sąskaitos';
    }
}
