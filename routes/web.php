<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\Report\ReportController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tracking', [PublicTrackingController::class, 'index'])->name('public.tracking');
Route::get('/tracking/{orderCode}', [PublicTrackingController::class, 'show'])->name('tracking.show');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/orders', [ReportController::class, 'orders'])->name('orders');
        Route::get('/deliveries', [ReportController::class, 'deliveries'])->name('deliveries');
        Route::get('/driver-performance', [ReportController::class, 'driverPerformance'])->name('driver-performance');
        
        // Exports
        Route::get('/orders/export/excel', [ReportController::class, 'exportOrdersExcel'])->name('orders.export.excel');
        Route::get('/orders/export/pdf', [ReportController::class, 'exportOrdersPdf'])->name('orders.export.pdf');
        Route::get('/deliveries/export/excel', [ReportController::class, 'exportDeliveriesExcel'])->name('deliveries.export.excel');
        Route::get('/deliveries/export/pdf', [ReportController::class, 'exportDeliveriesPdf'])->name('deliveries.export.pdf');
        
        // API
        Route::get('/kpi-summary', [ReportController::class, 'kpiSummary'])->name('kpi-summary');
    });
});
