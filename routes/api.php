<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\VehiclesController;

Route::get('brand', [BrandController::class, 'index']);
Route::get('vehicle', [VehiclesController::class, 'index']);