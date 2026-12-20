<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

Schedule::command('bni:send-deadline-reminders')->dailyAt('08:00')->withoutOverlapping();
Schedule::command('bni:prune-audit-logs')->weeklyOn(0, '02:30')->withoutOverlapping();
