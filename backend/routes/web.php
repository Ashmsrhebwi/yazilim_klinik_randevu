<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Legal & Compliance (Guest)
Route::get('/privacy-policy', function () {
    return view('legal.privacy-policy');
})->name('privacy.policy');

Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if (!$user) {
        return redirect()->route('login');
    }

    return match ($user->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'provider' => redirect()->route('provider.dashboard'),
        'patient' => redirect()->route('patient.dashboard'),
        default => redirect()->route('profile.show'),
    };
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // KVKK Data Actions
    Route::get('/account/export', [AccountController::class, 'export'])->name('account.export');
    Route::delete('/account/delete', [AccountController::class, 'destroy'])->name('account.delete');

    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
});

// Role-based routes
Route::prefix('patient')->name('patient.')->group(base_path('routes/patient.php'));
Route::prefix('provider')->name('provider.')->group(base_path('routes/provider.php'));
Route::prefix('admin')->name('admin.')->group(base_path('routes/admin.php'));

// Instructor Exact API Paths
use App\Http\Controllers\Api\AppointmentApiController;
use App\Http\Controllers\Api\AvailableSlotApiController;

Route::get('/available-slots', [AvailableSlotApiController::class, 'index']);
Route::post('/register', [App\Http\Controllers\Api\AuthApiController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/appointments', [AppointmentApiController::class, 'index']);
    Route::post('/appointments', [AppointmentApiController::class, 'store']);
    Route::get('/appointments/{id}', [AppointmentApiController::class, 'show']);
    Route::put('/appointments/{id}', [AppointmentApiController::class, 'update']);
    Route::delete('/appointments/{id}', [AppointmentApiController::class, 'destroy']);
});

require __DIR__.'/auth.php';
