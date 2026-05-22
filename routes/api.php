<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ServiceController;

// Route Resource otomatis untuk fungsi index, store, show, update, dan destroy
Route::apiResource("services", ServiceController::class);

// Route Patch tambahan khusus untuk fungsi activate dan deactivate
Route::patch("services/{service}/activate", [ServiceController::class, "activate"]);
Route::patch("services/{service}/deactivate", [ServiceController::class, "deactivate"]);