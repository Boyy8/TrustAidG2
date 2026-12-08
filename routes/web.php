<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TokenRedemptionController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Default Entry Point
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('petakom.redemption');
});

/*
|--------------------------------------------------------------------------
| MODULE 1: User Profile & Authentication (Assigned to Teammate)
|--------------------------------------------------------------------------
*/
// Add Module 1 routes here...


/*
|--------------------------------------------------------------------------
| MODULE 2: Eligibility Identification & Approval (Assigned to Teammate)
|--------------------------------------------------------------------------
*/
// Add Module 2 routes here...


/*
|--------------------------------------------------------------------------
| MODULE 3: Token Generation & Management (Assigned to Teammate)
|--------------------------------------------------------------------------
*/
// Add Module 3 routes here...


/*
|==========================================================================
| MODULE 4: Token Redemption, Validation & Reporting (YOUR MODULE)
|==========================================================================
*/

// 4A. ManageTokenRedemption Views & Actions
Route::prefix('module4')->group(function () {
    // Student Role (Yellow Theme)
    Route::get('/student/redemption/{studentId?}', [TokenRedemptionController::class, 'studentRedemption'])
        ->name('student.redemption');

    // PETAKOM Mart Vendor Role (Green Theme)
    Route::get('/petakom/redemption', [TokenRedemptionController::class, 'petakomRedemption'])
        ->name('petakom.redemption');
    Route::post('/petakom/redemption/process', [TokenRedemptionController::class, 'processRedemption'])
        ->name('petakom.process');
    Route::get('/petakom/transactions', [TokenRedemptionController::class, 'petakomTransactions'])
        ->name('petakom.transactions');

    // TD HEPA & PETAKOM Advisor Role (Orange Theme)
    Route::get('/tdhepa/logs', [TokenRedemptionController::class, 'tdhepaLogs'])
        ->name('tdhepa.logs');

    // Faculty Administrator Role (Navy Blue Theme)
    Route::get('/admin/monitoring', [TokenRedemptionController::class, 'adminMonitoring'])
        ->name('admin.monitoring');

    // 4B. ReportView (Redemption* Views)
    Route::get('/reports/redemption', [ReportController::class, 'redemptionReport'])
        ->name('reports.redemption');
    Route::get('/reports/redemption/export', [ReportController::class, 'redemptionExport'])
        ->name('reports.redemption.export');
});