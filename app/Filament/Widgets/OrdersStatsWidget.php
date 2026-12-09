<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OrdersStatsWidget extends BaseWidget
{
    protected ?string $heading = 'Užsakymų statistika';

    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        $total = Order::count();

        $active = Order::whereIn('status', [
            Order::STATUS_PENDING,
            Order::STATUS_READY_TO_PICK_UP,
            Order::STATUS_RESERVED,
            Order::STATUS_SHIPPING,
            Order::STATUS_COLLECTED,
        ])->count();

        $delivered = Order::where('status', Order::STATUS_DELIVERED)->count();

        $unpaid = Order::where('status', Order::STATUS_UNPAYED)->count();

        return [
            Stat::make('Iš viso užsakymų', $total)
                ->description('Visi sistemos užsakymai')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('primary'),

            Stat::make('Aktyvūs', $active)
                ->description('Vykdomi / laukiantys / rezervuoti')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('info'),

            Stat::make('Pristatyti', $delivered)
                ->description('Sėkmingai pristatyti')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Neapmokėti', $unpaid)
                ->description('Laukiantys apmokėjimo')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('warning'),
        ];
    }
}


