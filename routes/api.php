<?php

use App\Http\Controllers\EnvironmentController;
use App\Http\Controllers\FinishController;
use App\Http\Controllers\GrowController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\MistController;
use App\Http\Controllers\OperationController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\PlantTrackingController;
use App\Http\Controllers\PlantVarController;
use App\Http\Controllers\PressController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\StorageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('seats',SeatController::class);
Route::apiResource('environments',EnvironmentController::class);
Route::apiResource('locations',LocationController::class);
Route::apiResource('plants',PlantController::class);
Route::apiResource('plant_vars',PlantVarController::class);
Route::apiResource('plant_trackings',PlantTrackingController::class);
Route::apiResource('storages',StorageController::class);
Route::apiResource('mists',MistController::class);
Route::apiResource('presses',PressController::class);
Route::apiResource('grows',GrowController::class);
Route::apiResource('finishes',FinishController::class);
Route::apiResource('operations',OperationController::class);