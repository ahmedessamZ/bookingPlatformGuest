<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();


Schedule::command('booking:reminder')->everyFiveMinutes();
Schedule::command('booking:cancellation-reminder')->everyTenMinutes();
Schedule::command('booking:auto-cancel')->everyFiveMinutes();
Schedule::command('booking:auto-complete')->everyFiveMinutes();
Schedule::command('booking:auto-delete_for_new')->everyFiveMinutes();
Schedule::command('booking:auto-sending-review-url')->daily();
