<?php

use App\Http\Controllers\Provider\DashboardController;
use App\Http\Controllers\Provider\ProviderProfileController;
use App\Http\Controllers\Provider\AppointmentController;
use App\Http\Controllers\Provider\WorkingHoursController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'provider'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile/edit', [ProviderProfileController::class, 'edit'])->name('profile.edit_professional');
    Route::put('/profile', [ProviderProfileController::class, 'update'])->name('profile.update_professional');

    // Appointment management
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::put('/appointments/{id}/status', [AppointmentController::class, 'updateStatus'])->name('appointments.update-status');

    // Working hours & slots
    Route::get('/working-hours', [WorkingHoursController::class, 'index'])->name('working-hours.index');
    Route::get('/working-hours/create', [WorkingHoursController::class, 'create'])->name('working-hours.create');
    Route::post('/working-hours', [WorkingHoursController::class, 'store'])->name('working-hours.store');
    Route::delete('/working-hours/{id}', [WorkingHoursController::class, 'destroy'])->name('working-hours.destroy');

    // Quick availability toggle (AJAX)
    Route::post('/availability/toggle/{id}', [\App\Http\Controllers\Provider\AvailabilityController::class, 'toggle'])->name('availability.toggle');
    Route::post('/availability/bulk-toggle', [\App\Http\Controllers\Provider\AvailabilityController::class, 'bulkToggle'])->name('availability.bulk-toggle');
});
