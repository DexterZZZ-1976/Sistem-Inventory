<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockInController;
use App\Http\Controllers\StockOutController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    // Dashboard - different views for different roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Users - for super_admin and admin
    Route::get('/users', [UserController::class, 'index'])->middleware('role:super_admin,admin')->name('users.index');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('role:super_admin,admin')->name('users.destroy');
    
    // Super Admin - User management (create, edit)
    Route::middleware('role:super_admin')->prefix('super-admin')->name('super_admin.')->group(function () {
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
        
        // Activity logs
        Route::get('/activity-logs', [UserController::class, 'activityLogs'])->name('activity_logs');
        
        // System settings
        Route::get('/settings', [UserController::class, 'settings'])->name('settings');
        Route::post('/settings', [UserController::class, 'updateSettings'])->name('update_settings');
    });

    // Products - accessible by all authenticated users
    Route::resource('products', ProductController::class);

    // Stock In - accessible by all authenticated users
    Route::resource('stock-in', StockInController::class);

    // Stock Out - accessible by admin, super_admin, and warehouse/staff
    Route::resource('stock-out', StockOutController::class)->middleware('role:super_admin,admin,warehouse');

    // Reports - for admin and super_admin
    Route::prefix('reports')->middleware('role:admin,super_admin')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/stock', [ReportController::class, 'stockReport'])->name('reports.stock');
        Route::get('/transactions', [ReportController::class, 'transactionReport'])->name('reports.transactions');
        Route::get('/category', [ReportController::class, 'categoryReport'])->name('reports.category');
        
        // Download routes
        Route::get('/stock/download', [ReportController::class, 'downloadStockReport'])->name('reports.stock.download');
        Route::get('/transactions/download', [ReportController::class, 'downloadTransactionReport'])->name('reports.transactions.download');
        Route::get('/category/download', [ReportController::class, 'downloadCategoryReport'])->name('reports.category.download');
    });
});

require __DIR__.'/auth.php';
