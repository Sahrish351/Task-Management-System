<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

// CHANGE YEH LINE - Root route direct dashboard pe le jayegi
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
require __DIR__.'/auth.php';

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Task Routes
    Route::resource('tasks', TaskController::class);
    
    // Notification Route
    Route::get('/notifications/check', [NotificationController::class, 'checkNotifications'])->name('notifications.check');
});