<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\SubscriptionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// ==================== ROUTE UNTUK SERVICES ====================
// Poin 7: Endpoint khusus untuk mengubah status Service (PATCH)
Route::patch('services/{service}/change-status', [ServiceController::class, 'changeStatus']);
// Poin 1, 2, 3, 4, 5, 6: Meng-handle Create, Read, Update, Delete, & Filter Status
Route::apiResource('services', ServiceController::class);


// ==================== ROUTE UNTUK CUSTOMERS ====================
// Poin 7: Endpoint khusus untuk mengubah status Customer (PATCH)
Route::patch('customers/{customer}/change-status', [CustomerController::class, 'changeStatus']);
// Poin 1, 2, 3, 4, 5, 6: Meng-handle Create, Read, Update, Delete, & Filter Status
Route::apiResource('customers', CustomerController::class);


// ==================== ROUTE UNTUK SUBSCRIPTIONS ====================
// Poin 1, 4, 5, 7: Meng-handle transaksi langganan dan update status langganan
// (Sesuai request dosen: tidak ada fitur Update Data selain status & tidak ada fitur Delete)
Route::apiResource('subscriptions', SubscriptionController::class)->except(['destroy']);