<?php

use App\Http\Controllers\AdminQueueController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicQueueController;
use Illuminate\Support\Facades\Route;

// Halaman utama publik (tanpa login)
Route::get('/', [PublicQueueController::class, 'index'])->name('home');
Route::get('/queues/status', [PublicQueueController::class, 'status'])->name('queues.status');

// Halaman dan aksi Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        Route::get('/dashboard', [AdminQueueController::class, 'index'])->name('dashboard');
        Route::post('/queues/next', [AdminQueueController::class, 'next'])->name('queues.next');
        Route::post('/queues/previous', [AdminQueueController::class, 'previous'])->name('queues.previous');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });
});
