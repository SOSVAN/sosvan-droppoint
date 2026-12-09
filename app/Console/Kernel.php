<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Tikrinti vėluojančius pristatymus kas valandą
        $schedule->command('orders:check-late-deliveries')
            ->hourly()
            ->withoutOverlapping()
            ->runInBackground();

        $schedule->command('business-invoices:issue-monthly')
            ->dailyAt('00:10')
            ->withoutOverlapping();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
        require base_path('routes/console.php');
    }
}
