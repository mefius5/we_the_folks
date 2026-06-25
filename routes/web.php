<?php

use App\Http\Controllers\AdServeController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/dashboard');
});

// Dashboard: advertisement data in a simple table.
Route::get('/dashboard', [DashboardController::class, 'index']);

// Generated advertisement code (the "combined advertisement code").
Route::get('/ads/{advertisement}/index.html', [AdServeController::class, 'indexHtml']);
Route::get('/ads/{advertisement}/scripts.js', [AdServeController::class, 'scripts']);
