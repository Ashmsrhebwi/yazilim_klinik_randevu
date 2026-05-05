<?php

use App\Http\Controllers\Patient\DashboardController;
use App\Http\Controllers\Patient\ProviderController;
use App\Http\Controllers\Patient\AvailableTimeController;
use App\Http\Controllers\Patient\AppointmentController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'patient'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/appointments/history', [\App\Http\Controllers\Patient\AppointmentHistoryController::class, 'index'])->name('appointments.history');

    Route::get('/providers', [ProviderController::class, 'index'])->name('providers.index');
    Route::get('/providers/{id}', [ProviderController::class, 'show'])->name('providers.show');

    // Advanced availability
    Route::get('/providers/{providerId}/available-times', [AvailableTimeController::class, 'index'])->name('providers.available-times');
    Route::get('/providers/{providerId}/available-dates', [AvailableTimeController::class, 'availableDates'])->name('providers.available-dates');

    // Appointments
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create/{availableTimeId}', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{id}/confirmation', [AppointmentController::class, 'confirmation'])->name('appointments.confirmation');
    Route::get('/appointments/{id}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{id}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');
    Route::post('/appointments/{id}/cancel', [AppointmentController::class, 'cancel'])->name('appointments.cancel');
});
