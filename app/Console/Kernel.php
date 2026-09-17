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
        // Send follow-up reminders daily at 9 AM
        $schedule->command('followups:send-reminders')->dailyAt('09:00');
        
        // Send task reminders daily at 9 AM
        $schedule->command('tasks:send-reminders')->dailyAt('09:00');
        
        // Send confirmation reminders daily at 9 AM
        $schedule->command('confirmations:send-reminders')->dailyAt('09:00');

        // Process pending WhatsApp payment reminders every minute
        $schedule->command('whatsapp:send-pending-reminders')->everyMinute();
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
