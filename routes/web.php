<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TargetController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\WorkSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/transaksi', [TransactionController::class, 'index'])->name('transactions.index');
    Route::resource('pendapatan', IncomeController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->names('incomes')->parameters(['pendapatan' => 'income']);
    Route::resource('pengeluaran', ExpenseController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])
        ->names('expenses')->parameters(['pengeluaran' => 'expense']);

    Route::get('/laporan', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/target', [TargetController::class, 'index'])->name('targets.index');
    Route::post('/target', [TargetController::class, 'store'])->name('targets.store');
    Route::delete('/target/{target}', [TargetController::class, 'destroy'])->name('targets.destroy');

    Route::resource('sesi', WorkSessionController::class)->only(['index', 'store', 'edit', 'update', 'destroy'])
        ->names('sessions')->parameters(['sesi' => 'workSession']);

    Route::get('/pengaturan', [SettingsController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/kategori', [SettingsController::class, 'storeCategory'])->name('settings.categories.store');
    Route::patch('/pengaturan/kategori/{category}', [SettingsController::class, 'toggleCategory'])->name('settings.categories.toggle');
});
