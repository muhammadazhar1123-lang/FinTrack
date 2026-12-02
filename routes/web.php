<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\GlobalCategoryController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportPdfController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Pengunjung yang belum login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');
});

// Pengguna yang sudah login
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Dashboard User
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    // Laporan Keuangan User
      Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');
        // Download Laporan PDF
      Route::get('/reports/pdf', [ReportPdfController::class, 'download'])
       ->name('reports.pdf');
    // Route khusus Admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // Pengelolaan Kategori Global
    Route::get('/categories', [GlobalCategoryController::class, 'index'])
    ->name('categories.index');

    Route::post('/categories', [GlobalCategoryController::class, 'store'])
    ->name('categories.store');

     Route::delete('/categories/{category}', [GlobalCategoryController::class, 'destroy'])
    ->name('categories.destroy');

    // Daftar Semua Transaksi
    Route::get('/transactions', [AdminTransactionController::class, 'index'])
    ->name('transactions.index');

        // Dashboard Admin
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // Pengelolaan Pengguna
        Route::get('/users', [UserManagementController::class, 'index'])
            ->name('users.index');

        Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])
            ->name('users.destroy');
    });

    // Transaksi User
    Route::resource('transactions', TransactionController::class)
        ->except(['show']);

    // Kategori User
    Route::resource('categories', CategoryController::class)
        ->only(['index', 'store', 'destroy']);
});
