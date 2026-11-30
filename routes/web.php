<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Votes;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// The public auth pages are gone (only an admin login will exist); send old links and bots home.
foreach ([
    'login', 'register', 'logout', 'dashboard', 'profile',
    'password/reset', 'password/reset/{token}', 'password/confirm', 'forgot-password',
    'reset-password/{token}', 'confirm-password', 'verify-email', 'verify-email/{id}/{hash}',
] as $legacy) {
    Route::redirect($legacy, '/');
}

Route::get('/prezidentiale2025', [HomeController::class, 'index'])
    ->name('prezidentiale2025');

Route::get('/status.json', [HomeController::class, 'status']);

Route::controller(Votes::class)
    ->group(function () {
        Route::get('/varsta', 'varsta');
    });
