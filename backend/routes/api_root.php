<?php

use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\AvailableSlotApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Root API Routes (Instructor Requirements)
|--------------------------------------------------------------------------
|
| These routes are mapped without the /api prefix exactly as requested
| by the instructor. They still utilize the 'api' middleware group.
|
*/

// Public endpoint
Route::get('/available-slots', [AvailableSlotApiController::class, 'index']);

// Protected endpoints
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/appointments', [AppointmentApiController::class, 'index']);
    Route::post('/appointments', [AppointmentApiController::class, 'store']);
    Route::get('/appointments/{id}', [AppointmentApiController::class, 'show']);
    Route::put('/appointments/{id}', [AppointmentApiController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentApiController::class, 'destroy']);
});
