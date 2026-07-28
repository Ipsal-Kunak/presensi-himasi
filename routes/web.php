<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Redirect root to login or dashboard
Route::get('/', function () {
    return redirect()->route('login');
});

// Public QR Attendance Route
Route::get('/presensi/{qr_token}', [AttendanceController::class, 'show'])->name('presensi.show');
Route::post('/presensi/{qr_token}', [AttendanceController::class, 'submit'])
    ->middleware('throttle:10,1')
    ->name('presensi.submit');

// Public Member Self-Registration Route (if not in database)
Route::get('/register-anggota', [AttendanceController::class, 'showRegister'])->name('presensi.register');
Route::post('/register-anggota', [AttendanceController::class, 'submitRegister'])
    ->middleware('throttle:10,1')
    ->name('presensi.register.submit');

// Admin Authenticated Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Modules
    Route::resource('divisions', DivisionController::class);
    Route::resource('members', MemberController::class);
    Route::resource('events', EventController::class);

    // QR & Event Special Actions
    Route::get('/events/{event}/qr', [EventController::class, 'showQr'])->name('events.qr');
    Route::post('/events/{event}/qr/refresh', [EventController::class, 'refreshQr'])->name('events.qr.refresh');
    Route::get('/events/{event}/qr/print', [EventController::class, 'printQr'])->name('events.qr.print');
    Route::get('/events/{event}/attendance-count', [EventController::class, 'attendanceCount'])->name('events.attendance-count');
    Route::get('/events/{event}/export', [EventController::class, 'exportExcel'])->name('events.export');

    // Attendance History
    Route::get('/history', [DashboardController::class, 'history'])->name('history.index');
});

// Profile Routes (Breeze default)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
