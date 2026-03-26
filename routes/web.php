<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth Routes
Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::get('/arsip-konten', [PostController::class, 'index'])->name('user.posts.index');
    
    // Profil & Password
    Route::get('/profile', [DashboardController::class, 'profile'])->name('user.profile');
    Route::post('/profile/update', [DashboardController::class, 'updateProfile'])->name('user.profile.update');
    Route::post('/update-password', [DashboardController::class, 'updatePassword'])->name('user.password.update');
});