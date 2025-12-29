<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
    Route::get('calibration-jobs', [\App\Http\Controllers\Api\CalibrationJobController::class, 'index']);
    Route::get('calibration-jobs/{id}', [\App\Http\Controllers\Api\CalibrationJobController::class, 'show']);
    Route::patch('calibration-jobs/{id}/status', [\App\Http\Controllers\Api\CalibrationJobController::class, 'updateStatus']);
    Route::post('calibration-jobs/{id}/certificate', [\App\Http\Controllers\Api\CalibrationJobController::class, 'uploadCertificate']);
});
