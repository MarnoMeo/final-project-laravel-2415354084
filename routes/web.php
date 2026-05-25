<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\SubscriptionController;

// Rute Dasar
Route::get('/', function () { return view('welcome'); });
Route::get('/customers', function () { return view('customers'); });

// Rute Services
Route::get('/services', [ServiceController::class, 'index']);
Route::post('/services', [ServiceController::class, 'store']);
Route::post('/services/{service}/update', [ServiceController::class, 'update']);
Route::post('/services/{service}/delete', [ServiceController::class, 'destroy']);
Route::post('/services/{service}/toggle', [ServiceController::class, 'changeStatus']);

// Rute Subscription
Route::get('/subscription', [SubscriptionController::class, 'index']);