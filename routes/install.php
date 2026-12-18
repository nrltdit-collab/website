<?php

use App\Http\Controllers\InstallController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web installer (frozen after first successful install)
|--------------------------------------------------------------------------
|
| These routes are registered outside the "web" middleware group on purpose:
| on a fresh upload there is no .env / APP_KEY yet, and the session/cookie
| stack would fail without one. The controller refuses to run once
| storage/installed.lock exists (or a configured .env is present), so the
| wizard is a one-time setup step.
|
*/

Route::get('/install', [InstallController::class, 'show'])
    ->middleware('throttle:20,1')
    ->name('install.show');

Route::post('/install', [InstallController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('install.store');
