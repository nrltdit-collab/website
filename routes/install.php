<?php

use App\Http\Controllers\InstallController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Installer routes
|--------------------------------------------------------------------------
|
| These run before the application is configured: on a fresh upload there is
| no .env / APP_KEY yet, so they must stay off the session, cache and
| database. Rate limiting is handled inside the controller with a file.
|
*/

Route::get('/install', [InstallController::class, 'index']);
Route::post('/install', [InstallController::class, 'store']);
