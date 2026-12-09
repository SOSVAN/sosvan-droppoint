<?php

namespace App\Filament\Resources\DriverPaymentResource\Pages;

use App\Filament\Resources\DriverPaymentResource;
use App\Models\DriverPayment;
use App\Services\DriverPaymentService;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Components\Tab;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class ListDriverPayments extends ListRecords
{
    protected static string $resource = DriverPaymentResource::class;

    public function getDefaultActiveTab(): string
    {
        return 'pending';
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Laukia apmokėjimo')
                ->badge($this->getPendingCount())
                ->badgeColor('warning')
                ->modifyQueryUsing(function ($query) {
                    // This ensures the tab is properly registered
                    return $query;
                }),
            'paid' => Tab::make('Apmokėti')
                ->badge($this->getPaidCount())
                ->badgeColor('success')
                ->modifyQueryUsing(function ($query) {
                    // This ensures the tab is properly registered
                    return $query;
                }),
        ];
    }

    protected function getPendingCount(): int
    {
        $service = new DriverPaymentService();
        return $service->getDriverPayments('pending')->count();
    }

    protected function getPaidCount(): int
    {
        return DriverPayment::count();
    }

    public function table(Table $table): Table
    {
        // Get active tab from Filament (set by tabs component)
        $activeTab = $this->activeTab ?? $this->getDefaultActiveTab();
        
        // "Laukia apmokėjimo" skiltis - rodo neapmokėtus
        if ($activeTab === 'pending') {
            return $this->pendingTable($table);
        }
        
        // "Apmokėti" skiltis - rodo mokėjimų istoriją
        return $this->paidTable($table);
    }

    // Force re-render when tab changes (Livewire lifecycle)
    public function updatedActiveTab(): void
    {
        $this->resetTable();
    }

    protected function pendingTable(Table $table): Table
    {
        $service = new DriverPaymentService();
        $drivers = $service->getDriverPayments('pending');

        return $table
            ->query(\App\Models\Driver::query()->whereIn('id', $drivers->pluck('id')))
            ->columns([
                Tables\Columns\TextColumn::make('driver_code')
                    ->label('Vairuotojo kodas')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('user.phone')
                    ->label('Telefonas')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Vardas')
                    ->searchable()
                    ->formatStateUsing(fn ($record) => trim($record->user->name . ' ' . $record->user->surname)),
                
                Tables\Columns\TextColumn::make('bank_account_number')
                    ->label('Banko sąskaita')
                    ->placeholder('Nenurodyta')
                    ->copyable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Pervežimų sk.')
                    ->state(function ($record) use ($service) {
                        return $service->getDriverPayments('pending')
                            ->where('id', $record->id)
                            ->first()
                            ->orders_count ?? 0;
                    })
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Bendra suma')
                    ->state(function ($record) use ($service) {
                        return $service->getDriverPayments('pending')
                            ->where('id', $record->id)
                            ->first()
                            ->total_amount ?? '0.00';
                    })
                    ->money('EUR')
                    ->weight('bold')
                    ->color('success')
                    ->size('lg'),
            ])
            ->actions([
                Action::make('mark_as_paid')
                    ->label('SUMOKĖTA')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading('Patvirtinti mokėjimą')
                    ->modalDescription(fn ($record) => "Ar tikrai norite pažymėti, kad vairuotojui {$record->driver_code} apmokėta?")
                    ->action(function ($record) use ($service) {
                        $updatedCount = $service->markDriverOrdersAsPaid($record->id);
                        
                        Notification::make()
                            ->success()
                            ->title('Mokėjimas patvirtintas')
                            ->body("Pažymėta {$updatedCount} užsakymų kaip sumokėta vairuotojui {$record->driver_code}")
                            ->send();
                        
                        $this->redirect(route('filament.admin.resources.driver-payments.index', ['activeTab' => 'pending']));
                    }),
            ])
            ->bulkActions([])
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->poll('30s');
    }

    protected function paidTable(Table $table): Table
    {
        return $table
            ->query(DriverPayment::query()->with(['driver.user', 'orders']))
            ->columns([
                Tables\Columns\TextColumn::make('driver.driver_code')
                    ->label('Vairuotojo kodas')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('driver.user.phone')
                    ->label('Telefonas')
                    ->searchable()
                    ->copyable(),
                
                Tables\Columns\TextColumn::make('driver.user.name')
                    ->label('Vardas')
                    ->searchable()
                    ->formatStateUsing(fn ($record) => trim($record->driver->user->name . ' ' . $record->driver->user->surname)),
                
                Tables\Columns\TextColumn::make('paid_at')
                    ->label('Mokėjimo data')
                    ->dateTime('Y-m-d H:i')
                    ->sortable()
                    ->weight('medium')
                    ->color('primary'),
                
                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Pervežimų sk.')
                    ->badge()
                    ->color('info')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('total_amount')
                    ->label('Sumokėta suma')
                    ->money('EUR')
                    ->weight('bold')
                    ->color('success')
                    ->size('lg')
                    ->sortable(),
            ])
            ->actions([
                Action::make('view_orders')
                    ->label('Peržiūrėti užsakymus')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->modalHeading(fn ($record) => "Mokėjimas #{$record->id} - Užsakymai ({$record->orders_count})")
                    ->modalDescription(fn ($record) => "Vairuotojas: {$record->driver->user->name} {$record->driver->user->surname} ({$record->driver->driver_code}) | Sumokėta: " . number_format($record->total_amount, 2) . " € | Data: " . $record->paid_at->format('Y-m-d H:i'))
                    ->modalContent(fn ($record) => view('filament.modals.driver-payment-orders', [
                        'payment' => $record,
                        'orders' => $record->orders()->with(['pickupCity', 'deliveryCity', 'deliveryType'])->get()
                    ]))
                    ->modalWidth('7xl')
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->slideOver(),
            ])
            ->defaultSort('paid_at', 'desc')
            ->bulkActions([])
            ->paginated([10, 25, 50, 100])
            ->defaultPaginationPageOption(25)
            ->poll('30s');
    }

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\Action::make('calculate_payments')
                ->label('Perskaičiuoti mokėjimus')
                ->icon('heroicon-o-calculator')
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading('Perskaičiuoti mokėjimų sumas')
                ->modalDescription('Automatiškai apskaičiuos vairuotojų mokėjimo sumas visiems užbaigtims pervežimams (pristatytos ir atsimtos siuntos), kuriems jos dar nebuvo apskaičiuotos.')
                ->action(function () {
                    $service = new DriverPaymentService();
                    $updated = $service->calculateMissingPaymentAmounts();
                    
                    Notification::make()
                        ->success()
                        ->title('Mokėjimai perskaičiuoti')
                        ->body("Atnaujinta {$updated} užsakymų.")
                        ->send();
                    
                    $this->redirect(route('filament.admin.resources.driver-payments.index'));
                }),
        ];
    }
}
