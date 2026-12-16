<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagement\AuthController;
use App\Http\Controllers\UserManagement\ActivationController;
use App\Http\Controllers\UserManagement\StudentImportController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Default Entry Point: guests -> login, logged-in users -> their own home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return redirect($user->homeUrl());
    }
    return redirect()->route('login');
});

// TEMPORARY: use this to escape a stuck session. Delete before submitting.
Route::get('/force-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| MODULE 1: User & Access Management
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login-user', fn () => view('UserManagement.LoginUser'))->name('login');
    Route::post('/login-user', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/activate', [ActivationController::class, 'requestForm'])->name('activation.request');
    Route::post('/activate', [ActivationController::class, 'sendLink'])->name('activation.send');
    Route::get('/activate/{token}', [ActivationController::class, 'show'])->name('activation.show');
    Route::post('/activate/{token}', [ActivationController::class, 'store'])->name('activation.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('module1')->middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/students/import', [StudentImportController::class, 'form'])->name('students.import');
    Route::post('/students/import', [StudentImportController::class, 'import'])->name('students.import.store');
});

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
| MODULE 4: Token Redemption, Validation & Reporting (login required)
|==========================================================================
*/
Route::prefix('module4')->middleware('auth')->group(function () {

    // Student (Yellow Theme)
    Route::get('/student/redemption/{userId?}', [TokenController::class, 'studentView'])
        ->middleware('role:Student')->name('student.redemption');

    // PETAKOM Mart Vendor (Green Theme)
    Route::middleware('role:PETAKOM Mart')->group(function () {
        Route::get('/petakom/redemption', [TokenController::class, 'petakomRedemptionView'])->name('petakom.redemption');
        Route::post('/petakom/redemption/process', [TokenController::class, 'processRedemption'])->name('petakom.process');
        Route::get('/petakom/transactions', [TokenController::class, 'petakomTransactionView'])->name('petakom.transactions');
    });

    // TD HEPA & PETAKOM Advisor (Orange Theme)
    Route::get('/tdhepa/logs', [TokenController::class, 'tdhepaLogsView'])
        ->middleware('role:TD HEPA')->name('tdhepa.logs');

    // Faculty Administrator (Navy Blue Theme)
    Route::get('/admin/monitoring', [TokenController::class, 'adminMonitoringView'])
        ->middleware('role:Admin')->name('admin.monitoring');

    // Reports
    Route::middleware('role:Admin,TD HEPA')->group(function () {
        Route::get('/reports/redemption', [ReportController::class, 'redemptionReport'])->name('reports.redemption');
        Route::get('/reports/redemption/export', [ReportController::class, 'redemptionExport'])->name('reports.redemption.export');
    });
});