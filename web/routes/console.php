<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Dijalankan oleh Cron Job cPanel (php artisan schedule:run tiap menit, lihat deploy/README.md).
Schedule::command('model:prune')->daily()->at('02:00');
