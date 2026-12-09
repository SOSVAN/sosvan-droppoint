<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BusinessInvoiceResource\Pages;
use App\Models\BusinessInvoice;
use App\Models\BusinessSender;
use App\Models\Order;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Enums\MaxWidth;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;

class BusinessInvoiceResource extends Resource
{
    protected static ?string $model = BusinessInvoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Mėnesinės sąskaitos';

    protected static ?string $modelLabel = 'Mėnesinė sąskaita';

    protected static ?string $pluralModelLabel = 'Mėnesinės sąskaitos';

    protected static ?int $navigationSort = 12;

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return self::configureInvoiceTable($table);
    }

    public static function configureInvoiceTable(
        Table $table,
        bool $showBusinessSender = true,
        bool $showBusinessSenderFilter = true,
    ): Table
    {
        return $table
            ->defaultSort(BusinessInvoice::COL_PERIOD_START, 'desc')
            ->columns([
                Tables\Columns\TextColumn::make(BusinessInvoice::COL_INVOICE_NUMBER)
                    ->label('Sąskaitos nr.')
                    ->searchable()
                    ->sortable(),

                ...($showBusinessSender ? [
                    Tables\Columns\TextColumn::make('businessSender.business_name')
                        ->label('Verslo siuntėjas')
                        ->searchable()
                        ->sortable(),
                ] : []),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_PERIOD_START)
                    ->label('Laikotarpis')
                    ->formatStateUsing(fn ($state, BusinessInvoice $record): string => self::formatPeriod($record))
                    ->sortable(),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_SEQUENCE)
                    ->label('Dalis')
                    ->badge()
                    ->color(fn ($state): string => ((int) $state > 1) ? 'warning' : 'gray')
                    ->formatStateUsing(fn ($state): string => '#' . ((int) $state ?: 1))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('orders_count')
                    ->label('Užsakymai')
                    ->counts('orders')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_TOTAL_AMOUNT)
                    ->label('Suma')
                    ->money('eur')
                    ->sortable(),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_STATUS)
                    ->label('Būsena')
                    ->badge()
                    ->color(fn (?string $state): string => self::getInvoiceStatusColor($state))
                    ->formatStateUsing(fn (?string $state): string => self::getInvoiceStatusLabel($state))
                    ->sortable(),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_ISSUED_AT)
                    ->label('Išrašyta')
                    ->dateTime('Y-m-d H:i')
                    ->placeholder('—')
                    ->toggleable(),

                Tables\Columns\TextColumn::make(BusinessInvoice::COL_PAID_AT)
                    ->label('Apmokėta')
                    ->dateTime('Y-m-d H:i')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make(BusinessInvoice::COL_STATUS)
                    ->label('Būsena')
                    ->options([
                        BusinessInvoice::STATUS_OPEN => self::getInvoiceStatusLabel(BusinessInvoice::STATUS_OPEN),
                        BusinessInvoice::STATUS_ISSUED => self::getInvoiceStatusLabel(BusinessInvoice::STATUS_ISSUED),
                        BusinessInvoice::STATUS_PAID => self::getInvoiceStatusLabel(BusinessInvoice::STATUS_PAID),
                        BusinessInvoice::STATUS_CANCELLED => self::getInvoiceStatusLabel(BusinessInvoice::STATUS_CANCELLED),
                    ]),

                ...($showBusinessSenderFilter ? [
                    Tables\Filters\SelectFilter::make(BusinessInvoice::COL_BUSINESS_SENDER_ID)
                        ->label('Verslo siuntėjas')
                        ->options(fn (): array => BusinessSender::query()
                            ->orderBy(BusinessSender::COL_BUSINESS_NAME)
                            ->pluck(BusinessSender::COL_BUSINESS_NAME, 'id')
                            ->toArray())
                        ->searchable(),
                ] : []),
            ])
            ->actions([
                Tables\Actions\Action::make('orders')
                    ->label('Užsakymai')
                    ->icon('heroicon-o-list-bullet')
                    ->color('gray')
                    ->modalHeading(fn (BusinessInvoice $record): string => 'Užsakymai: ' . ($record->invoice_number ?: 'sąskaita #' . $record->id))
                    ->modalDescription(fn (BusinessInvoice $record): string => self::formatInvoiceSubtitle($record))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Uždaryti')
                    ->modalWidth(MaxWidth::SevenExtraLarge)
                    ->stickyModalHeader()
                    ->slideOver()
                    ->modalContent(fn (BusinessInvoice $record): View => view('filament.business-invoices.orders-drawer', [
                        'invoice' => $record->loadMissing([
                            'businessSender.user',
                            'orders.businessSender',
                            'orders.pickupCity',
                            'orders.deliveryCity',
                            'orders.deliveryType',
                            'orders.pickupDropPoint',
                            'orders.dropOffDropPoint',
                            'orders.driver.user',
                        ]),
                    ])),

                Tables\Actions\Action::make('exportPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->url(fn (BusinessInvoice $record): string => route('admin.business-invoices.export', $record))
                    ->openUrlInNewTab(),

                Tables\Actions\Action::make('issue')
                    ->label('Išrašyti')
                    ->icon('heroicon-o-document-check')
                    ->color('primary')
                    ->visible(fn (BusinessInvoice $record): bool => $record->status === BusinessInvoice::STATUS_OPEN)
                    ->requiresConfirmation()
                    ->modalHeading('Išrašyti mėnesinę sąskaitą?')
                    ->modalDescription('Sąskaita bus pažymėta kaip išrašyta, bet dar neapmokėta.')
                    ->modalSubmitActionLabel('Išrašyti')
                    ->action(function (BusinessInvoice $record): void {
                        $record->forceFill([
                            BusinessInvoice::COL_STATUS => BusinessInvoice::STATUS_ISSUED,
                            BusinessInvoice::COL_ISSUED_AT => $record->issued_at ?? now(),
                        ])->save();

                        Notification::make()
                            ->title('Sąskaita išrašyta')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('markPaid')
                    ->label('Apmokėta')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (BusinessInvoice $record): bool => $record->status !== BusinessInvoice::STATUS_PAID)
                    ->requiresConfirmation()
                    ->modalHeading('Pažymėti sąskaitą kaip apmokėtą?')
                    ->modalDescription('Bus užfiksuota apmokėjimo data ir sąskaitos būsena taps „Apmokėta“.')
                    ->modalSubmitActionLabel('Pažymėti apmokėta')
                    ->action(function (BusinessInvoice $record): void {
                        $record->forceFill([
                            BusinessInvoice::COL_STATUS => BusinessInvoice::STATUS_PAID,
                            BusinessInvoice::COL_ISSUED_AT => $record->issued_at ?? now(),
                            BusinessInvoice::COL_PAID_AT => now(),
                        ])->save();

                        Notification::make()
                            ->title('Sąskaita pažymėta kaip apmokėta')
                            ->success()
                            ->send();
                    }),

                Tables\Actions\Action::make('markUnpaid')
                    ->label('Neapmokėta')
                    ->icon('heroicon-o-arrow-uturn-left')
                    ->color('warning')
                    ->visible(fn (BusinessInvoice $record): bool => $record->status === BusinessInvoice::STATUS_PAID)
                    ->requiresConfirmation()
                    ->modalHeading('Grąžinti sąskaitą į neapmokėtą būseną?')
                    ->modalDescription('Apmokėjimo data bus išvalyta, sąskaita liks išrašyta.')
                    ->modalSubmitActionLabel('Pažymėti neapmokėta')
                    ->action(function (BusinessInvoice $record): void {
                        $record->forceFill([
                            BusinessInvoice::COL_STATUS => BusinessInvoice::STATUS_ISSUED,
                            BusinessInvoice::COL_PAID_AT => null,
                        ])->save();

                        Notification::make()
                            ->title('Sąskaita pažymėta kaip neapmokėta')
                            ->warning()
                            ->send();
                    }),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->with(['businessSender.user']);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBusinessInvoices::route('/'),
        ];
    }

    public static function formatPeriod(BusinessInvoice $invoice): string
    {
        return collect([
            $invoice->period_start?->format('Y-m-d'),
            $invoice->period_end?->format('Y-m-d'),
        ])->filter()->implode(' - ');
    }

    public static function formatInvoiceSubtitle(BusinessInvoice $invoice): string
    {
        return sprintf(
            '%s • %s • %s%s',
            $invoice->businessSender?->business_name ?? 'Verslo siuntėjas nerastas',
            self::formatPeriod($invoice),
            number_format((float) $invoice->total_amount, 2, ',', ' ') . ' €',
            ((int) $invoice->sequence > 1) ? ' • dalis #' . $invoice->sequence : ''
        );
    }

    public static function getInvoiceStatusLabel(?string $status): string
    {
        return match ($status) {
            BusinessInvoice::STATUS_OPEN => 'Kaupiama',
            BusinessInvoice::STATUS_ISSUED => 'Išrašyta',
            BusinessInvoice::STATUS_PAID => 'Apmokėta',
            BusinessInvoice::STATUS_CANCELLED => 'Atšaukta',
            default => $status ?: 'Nežinoma',
        };
    }

    public static function getInvoiceStatusColor(?string $status): string
    {
        return match ($status) {
            BusinessInvoice::STATUS_OPEN => 'gray',
            BusinessInvoice::STATUS_ISSUED => 'warning',
            BusinessInvoice::STATUS_PAID => 'success',
            BusinessInvoice::STATUS_CANCELLED => 'danger',
            default => 'gray',
        };
    }

    public static function getOrderStatusLabel(?string $status): string
    {
        return match ($status) {
            Order::STATUS_UNPAYED => 'Neapmokėta',
            Order::STATUS_PENDING => 'Ruošiama kurjeriui',
            Order::STATUS_READY_TO_PICK_UP => 'Ieškomas kurjeris',
            Order::STATUS_RESERVED => 'Atvyksta kurjeris',
            Order::STATUS_SHIPPING => 'Vykdomas pristatymas',
            Order::STATUS_COLLECTED => 'Gavėjas paėmė siuntą',
            Order::STATUS_DELIVERED => 'Siunta pristatyta',
            Order::STATUS_HIDDEN => 'Paslėptas',
            default => $status ?: 'Nežinoma',
        };
    }

    public static function getOrderStatusColor(?string $status): string
    {
        return match ($status) {
            Order::STATUS_UNPAYED => 'danger',
            Order::STATUS_PENDING, Order::STATUS_READY_TO_PICK_UP => 'primary',
            Order::STATUS_RESERVED => 'warning',
            Order::STATUS_SHIPPING, Order::STATUS_COLLECTED => 'info',
            Order::STATUS_DELIVERED => 'success',
            Order::STATUS_HIDDEN => 'gray',
            default => 'gray',
        };
    }

    public static function getPickupSummary(Order $order): string
    {
        if ($order->pickup_type === Order::PICKUP_TYPE_OFFICE) {
            return collect([
                'Ofisas',
                $order->pickup_address,
                $order->pickup_address_city,
                $order->pickup_zip_code,
            ])->filter()->implode(', ');
        }

        $dropPoint = $order->pickupDropPoint;

        return collect([
            'Drop Point',
            $dropPoint?->name,
            $dropPoint?->address,
            $order->pickupCity?->name,
            $dropPoint?->zip_code,
        ])->filter()->implode(', ');
    }

    public static function getDeliverySummary(Order $order): string
    {
        if ($order->dropOffDropPoint) {
            return collect([
                $order->dropOffDropPoint->type === 'udrop' ? 'LP EXPRESS' : 'Drop Point',
                $order->dropOffDropPoint->name,
                $order->dropOffDropPoint->address,
                $order->deliveryCity?->name,
                $order->dropOffDropPoint->zip_code,
            ])->filter()->implode(', ');
        }

        return $order->formatted_drop_off_address ?: 'Adresas nenurodytas';
    }
}
