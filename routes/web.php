<?php

use App\Http\Controllers\AuthController; // Import AuthController
use App\Http\Controllers\DashboardController; // Import DashboardController
use App\Http\Controllers\ReadingController; // Import ReadingController
use App\Http\Controllers\SettingController; // Import SettingController
use App\Http\Controllers\SummaryController; // Import SummaryController
use App\Http\Controllers\AlertController; // Import AlertController
use App\Http\Middleware\AuthMiddleware; // Import AuthMiddleware
use Illuminate\Support\Facades\Route; // Import Route facade

// Default landing page
Route::get('/', function () {
    return view('welcome'); // Return welcome view
});

// Authentication Routes (Public)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); // Show login page
Route::post('/login', [AuthController::class, 'login']); // Handle login submission
Route::get('/register', [AuthController::class, 'showRegister'])->name('register'); // Show register page
Route::post('/register', [AuthController::class, 'register']); // Handle registration submission

// Protected Routes (Require Login)
Route::middleware([AuthMiddleware::class])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Reading Routes
    Route::get('/readings', [ReadingController::class, 'index'])->name('readings.index'); // List all
    Route::get('/readings/create', [ReadingController::class, 'create'])->name('readings.create'); // Show form
    Route::post('/readings', [ReadingController::class, 'store'])->name('readings.store'); // Save new
    Route::get('/readings/edit/{id}', [ReadingController::class, 'edit'])->name('readings.edit'); // Show edit form
    Route::post('/readings/update/{id}', [ReadingController::class, 'update'])->name('readings.update'); // Update existing
    Route::get('/readings/delete/{id}', [ReadingController::class, 'delete'])->name('readings.destroy'); // Delete record

    // Settings Routes
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index'); // View settings
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.store'); // Save settings
    Route::post('/settings/profile', [SettingController::class, 'updateProfile'])->name('settings.profile.update'); // Update profile

    // Summary Route
    Route::get('/summary', [SummaryController::class, 'index'])->name('summary'); // View monthly summary

    // Alerts Routes
    Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index'); // View all alerts
    Route::get('/alerts/mark-read/{id}', [AlertController::class, 'markRead'])->name('alerts.mark-read'); // Mark as read

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin Routes (Require Admin Role)
    Route::middleware(['admin'])->group(function () {
        Route::get('/admin/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/admin/users', [\App\Http\Controllers\AdminController::class, 'users'])->name('admin.users');
        Route::get('/admin/users/deactivate/{id}', [\App\Http\Controllers\AdminController::class, 'deactivate'])->name('admin.users.deactivate');
        Route::get('/admin/users/activate/{id}', [\App\Http\Controllers\AdminController::class, 'activate'])->name('admin.users.activate');
        Route::get('/admin/readings', [\App\Http\Controllers\AdminController::class, 'readings'])->name('admin.readings');
        Route::get('/admin/alerts', [\App\Http\Controllers\AdminController::class, 'alerts'])->name('admin.alerts');
        Route::get('/admin/settings', [\App\Http\Controllers\AdminController::class, 'settings'])->name('admin.settings');
        Route::post('/admin/settings', [\App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');
    });
});


