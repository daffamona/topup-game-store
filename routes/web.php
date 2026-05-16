<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman utama redirect ke login
Route::get('/', function () {
    return redirect('/login');
});

// ==================== AUTHENTICATION ROUTES ====================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==================== ADMIN ROUTES ====================
Route::prefix('admin')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard & Data
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/data', [AdminController::class, 'index'])->name('admin.index');
    
    // Create
    Route::get('/create', [AdminController::class, 'create'])->name('admin.create');
    Route::post('/store', [AdminController::class, 'store'])->name('admin.store');
    
    // Edit & Update
    Route::get('/{id}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/{id}', [AdminController::class, 'update'])->name('admin.update');
    
    // Update Status (khusus update status saja)
    Route::put('/status/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
    
    // Delete
    Route::delete('/{id}', [AdminController::class, 'destroy'])->name('admin.destroy');
    
    // Laporan & Export
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/export-excel', [AdminController::class, 'exportExcel'])->name('admin.export');
});

// ==================== USER ROUTES (PELANGGAN) ====================
Route::prefix('user')->middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/topup', [UserController::class, 'topupForm'])->name('user.topup');
    Route::post('/topup', [UserController::class, 'store'])->name('user.store');
    Route::get('/riwayat', [UserController::class, 'riwayat'])->name('user.riwayat');
    Route::get('/export-excel', [UserController::class, 'exportExcel'])->name('user.exportExcel');
Route::get('/export-pdf', [UserController::class, 'exportPdf'])->name('user.exportPdf');
});