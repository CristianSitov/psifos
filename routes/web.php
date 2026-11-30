<?php

use Illuminate\Support\Facades\Route;

// Mini-projects (app/Projects/*) register their own routes.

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
