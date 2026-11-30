<?php

use App\Projects\Elections\Http\Controllers\HomeController;
use App\Projects\Elections\Http\Controllers\Votes;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    Route::get('/prezidentiale2025', [HomeController::class, 'index'])->name('prezidentiale2025');
    Route::get('/status.json', [HomeController::class, 'status']);
    // A 500 until the votes tables exist; fixing or dropping it is the user's call.
    Route::get('/varsta', [Votes::class, 'varsta']);
});
