<?php

use App\Services\LeadSheet;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Needs the server cron `php artisan schedule:run` every minute. Retries any lead the backup sheet missed.
Schedule::command('leads:sheet-sync')->everyFiveMinutes()->when(fn () => app(LeadSheet::class)->configured());
