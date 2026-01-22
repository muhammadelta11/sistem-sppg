<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Console\Scheduling\Schedule;

class ScheduleServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->app->booted(function () {
            $schedule = $this->app->make(Schedule::class);
            
            // Generate shopping list setiap hari jam 6 pagi untuk 7 hari ke depan
            $schedule->command('sppg:generate-shopping-list 7')
                ->dailyAt('06:00');
            
            // Reset unpurchased shopping list setiap hari jam 7 pagi
            $schedule->command('sppg:reset-unpurchased-shopping-list')
                ->dailyAt('07:00');
            
            // Generate PO harian setiap hari jam 8 pagi
            $schedule->command('sppg:generate-purchase-orders daily')
                ->dailyAt('08:00');
            
            // Contact suppliers setiap hari jam 9 pagi
            $schedule->command('sppg:contact-suppliers')
                ->dailyAt('09:00');
            
            // Check overdue invoices setiap hari jam 10 pagi
            $schedule->command('sppg:check-overdue-invoices')
                ->dailyAt('10:00');
            
            // Calculate daily balance setiap hari jam 23:00
            $schedule->command('sppg:calculate-daily-balance')
                ->dailyAt('23:00');
            
            // Generate billings setiap akhir bulan
            $schedule->command('sppg:generate-billings')
                ->monthlyOn(28, '23:00');
            
            // Generate AI predictions setiap hari jam 11 pagi
            $schedule->command('sppg:generate-stock-predictions')
                ->dailyAt('11:00');
            
            // Detect anomalies setiap hari jam 12 siang
            $schedule->command('sppg:detect-anomalies')
                ->dailyAt('12:00');
            
            // Send notifications setiap hari jam 13:00
            $schedule->command('sppg:send-notifications')
                ->dailyAt('13:00');
        });
    }
}
