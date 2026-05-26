<?php

namespace App\Console;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Console\ImportBooks;
use Illuminate\Console\Scheduling\Schedule;

class Kernel extends ConsoleKernel
{
    protected $commands = [
       \App\Console\Commands\ImportBooks::class,
       \App\Console\Commands\DetectBookEmotions::class,
       \App\Console\Commands\DetectBookGenres::class,
    ];

   protected function schedule(Schedule $schedule): void
{
    // Fetch new books every 6 hours
    $schedule->command('books:fetch-latest --subjects')
             ->everySixHours()
             ->withoutOverlapping()
             ->runInBackground();

    // Fix missing covers every hour
    $schedule->command('books:fetch-latest --covers-only')
             ->hourly()
             ->withoutOverlapping()
             ->runInBackground();
             // Re-detect emotions after every book fetch
$schedule->command('books:detect-emotions')
         ->daily()
         ->withoutOverlapping();
}

    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
