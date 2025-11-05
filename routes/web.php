<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🌐 Halaman umum
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/datadiri', [DataDiriController::class, 'index'])->name('datadiri');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// 📋 Aktivitas (CRUD)
Route::prefix('aktivitas')->group(function() {
    Route::get('/', [AktivitasController::class, 'index'])->name('aktivitas');
    Route::get('/create', [AktivitasController::class, 'create'])->name('aktivitas.create');
    Route::post('/', [AktivitasController::class, 'store'])->name('aktivitas.store');
    Route::get('/{id}/edit', [AktivitasController::class, 'edit'])->name('aktivitas.edit');
    Route::put('/{id}', [AktivitasController::class, 'update'])->name('aktivitas.update');
    Route::delete('/{id}', [AktivitasController::class, 'destroy'])->name('aktivitas.destroy');
});

// 👑 Admin routes
Route::prefix('admin')->name('admin.')->group(function () {

    // Login Admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // Logout Admin
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Dashboard admin dilindungi middleware
    Route::middleware(['auth', 'rosyid'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        
        // ✅ MANAJEMEN USER ROUTES
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});