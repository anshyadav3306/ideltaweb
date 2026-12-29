<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('idelta:expire-requests')->everyMinute()->timezone('Asia/Kolkata')->withoutOverlapping();
Schedule::command('idelta:clear-available-today')->dailyAt('00:00')->timezone('Asia/Kolkata')->withoutOverlapping();
Schedule::command('idelta:send-profile-reminders')->dailyAt('10:00')->timezone('Asia/Kolkata')->withoutOverlapping();
Schedule::command('idelta:auto-confirm-sessions')->everyMinute()->timezone('Asia/Kolkata')->withoutOverlapping();
