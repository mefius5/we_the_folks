<?php

use App\Http\Controllers\AdvertisementController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/advertisements', [AdvertisementController::class, 'index']);
Route::post('/advertisements', [AdvertisementController::class, 'store']);

Route::post('/advertisements/{advertisement}/events/{type}', [TrackingController::class, 'store']);
