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
        //For Testing
        // $schedule->command('orders:cancel')->everyMinute();
        // $schedule->command('orders:reject')->everyMinute();
        //For Every Day
        // $schedule->command('orders:reject')->daily();
        // $schedule->command('orders:cancel')->daily();
        // $schedule->command('extend:notification')->everyMinute();
        // $schedule->command('owner:balance')->everyMinute();
        $schedule->command('referrals:balance')->everyMinute();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
