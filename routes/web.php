<?php

use App\Http\Controllers\Frontend\HealthController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/health', HealthController::class)->name('health');

require __DIR__.'/admin.php';
