<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reminders:send', function () {
    $sent = app(\App\Services\Reminders::class)->dispatchDue();
    $this->info('Sent '.$sent.' reminder '.($sent === 1 ? 'email.' : 'emails.'));
})->purpose('Send compliance reminder emails that are due');
