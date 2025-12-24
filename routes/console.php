<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// ✅ Jadwalkan pengecekan SLA tiap 5 menit
Schedule::command('ticket:sla-check')->everyFiveMinutes();
