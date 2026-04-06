<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Jobs\DuplicateMasseSalarialeJob;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Schedule::job(new DuplicateMasseSalarialeJob)
    ->monthlyOn(1, '00:00');
// Schedule::job(new DuplicateMasseSalarialeJob)
//     ->everyMinute();