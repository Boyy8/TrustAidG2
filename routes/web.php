<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagement\AuthController;   // <-- add this
use App\Http\Controllers\TokenController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Default Entry Point
|--------------------------------------------------------------------------
*/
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
Route::prefix('module4')->group(function () {
    // Student Role (Yellow Theme)
    Route::get('/student/redemption/{userId?}', [TokenController::class, 'studentView'])
        ->name('student.redemption');

    // PETAKOM Mart Vendor Role (Green Theme)
    Route::get('/petakom/redemption', [TokenController::class, 'petakomRedemptionView'])
        ->name('petakom.redemption');
    Route::post('/petakom/redemption/process', [TokenController::class, 'processRedemption'])
        ->name('petakom.process');
    Route::get('/petakom/transactions', [TokenController::class, 'petakomTransactionView'])
        ->name('petakom.transactions');

    // TD HEPA & PETAKOM Advisor Role (Orange Theme)
    Route::get('/tdhepa/logs', [TokenController::class, 'tdhepaLogsView'])
        ->name('tdhepa.logs');

    // Faculty Administrator Role (Navy Blue Theme)
    Route::get('/admin/monitoring', [TokenController::class, 'adminMonitoringView'])
        ->name('admin.monitoring');

    // ReportView (Redemption* Views)
    Route::get('/reports/redemption', [ReportController::class, 'redemptionReport'])
        ->name('reports.redemption');
    Route::get('/reports/redemption/export', [ReportController::class, 'redemptionExport'])
        ->name('reports.redemption.export');
});
Route::get('/login-user', function () {
    return view('UserManagement.LoginUser');
})->name('login');

Route::post('/login-user', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
