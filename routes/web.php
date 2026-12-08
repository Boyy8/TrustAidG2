<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return redirect()->route('petakom.redemption');
});

// Module 4: ManageTokenRedemption [TA-PKG-V-04] via TokenController
Route::prefix('redemption')->group(function () {
    // Student View: Show token ID, balance & redemption notifications
    Route::get('/student/{userId?}', [TokenController::class, 'studentView'])->name('student.redemption');

    // PETAKOM Mart Views: Verify token, process redemption & view outlet transactions
    Route::get('/petakom', [TokenController::class, 'petakomRedemptionView'])->name('petakom.redemption');
    Route::post('/petakom/process', [TokenController::class, 'processRedemption'])->name('petakom.process');
    Route::get('/petakom/transactions', [TokenController::class, 'petakomTransactionView'])->name('petakom.transactions');

    // TD HEPA & Admin Monitoring Views
    Route::get('/tdhepa/logs', [TokenController::class, 'tdhepaLogsView'])->name('tdhepa.logs');
    Route::get('/admin/monitoring', [TokenController::class, 'adminMonitoringView'])->name('admin.monitoring');
});

// Module 4: ReportView [TA-PKG-V-05] via ReportController
Route::prefix('reports')->group(function () {
    Route::get('/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
    Route::get('/transactions', [ReportController::class, 'transactionReport'])->name('reports.transactions');
    Route::get('/vendor-sales', [ReportController::class, 'vendorSalesReport'])->name('reports.vendor');
    Route::get('/export', [ReportController::class, 'exportReport'])->name('reports.export');
});