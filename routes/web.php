<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagement\AuthController;
use App\Http\Controllers\UserManagement\ActivationController;
use App\Http\Controllers\UserManagement\StudentImportController;
use App\Http\Controllers\UserManagement\EligibilityNotifyController;
use App\Http\Controllers\UserManagement\ProfileController;
use App\Http\Controllers\UserManagement\UserManagementController;
use App\Http\Controllers\UserManagement\Module1ReportController;
use App\Http\Controllers\UserManagement\RegistrationController;
use App\Http\Controllers\EligibilityApprovalController;
use App\Http\Controllers\TokenController;
use App\Http\Controllers\TokenGenerateController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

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

/*
|--------------------------------------------------------------------------
| MODULE 1: User & Access Management
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login-user', function () {
        return response()->view('UserManagement.LoginUser')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
    })->name('login');
    Route::post('/login-user', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/activate', [ActivationController::class, 'requestForm'])->name('activation.request');
    Route::post('/activate', [ActivationController::class, 'sendLink'])->name('activation.send');
    Route::get('/activate/{token}', [ActivationController::class, 'show'])->name('activation.show');
    Route::post('/activate/{token}', [ActivationController::class, 'store'])->name('activation.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Every logged-in role: own profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
});

// Student: registration details
Route::middleware(['auth', 'role:Student'])->group(function () {
    Route::get('/registration', [RegistrationController::class, 'edit'])->name('registration.edit');
    Route::put('/registration', [RegistrationController::class, 'update'])->name('registration.update');
});

// Admin only
Route::prefix('module1')->middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/', fn () => view('UserManagement.Module1Hub'))->name('module1.hub');

    Route::get('/students/import', [StudentImportController::class, 'form'])->name('students.import');
    Route::post('/students/import', [StudentImportController::class, 'import'])->name('students.import.store');
    Route::get('/students/notify', [EligibilityNotifyController::class, 'index'])->name('students.notify');
    Route::post('/students/notify', [EligibilityNotifyController::class, 'send'])->name('students.notify.send');

    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
    Route::post('/users/{id}/toggle', [UserManagementController::class, 'toggle'])->name('users.toggle');
    Route::post('/users/{id}/resend', [UserManagementController::class, 'resend'])->name('users.resend');
});

// Admin + TD HEPA advisor: reports
Route::prefix('module1')->middleware(['auth', 'role:Admin,TD HEPA'])->group(function () {
    Route::get('/reports', [Module1ReportController::class, 'index'])->name('m1.reports');
    Route::get('/reports/shortlist/export', [Module1ReportController::class, 'exportShortlist'])->name('m1.reports.export');
});

/*
|--------------------------------------------------------------------------
| MODULE 2: Eligibility Identification & Approval
|--------------------------------------------------------------------------
*/
Route::prefix('module2')->middleware('auth')->group(function () {
    Route::middleware('role:TD HEPA')->group(function () {
        Route::get('/criteria', [EligibilityApprovalController::class, 'criteriaIndex'])->name('module2.criteria.index');
        Route::post('/criteria', [EligibilityApprovalController::class, 'criteriaStore'])->name('module2.criteria.store');
        Route::post('/criteria/{criteriaId}/activate', [EligibilityApprovalController::class, 'criteriaActivate'])->name('module2.criteria.activate');
    });

    Route::middleware('role:Admin')->group(function () {
        Route::get('/screening', [EligibilityApprovalController::class, 'screeningIndex'])->name('module2.screening.index');
        Route::post('/screening/run', [EligibilityApprovalController::class, 'runScreening'])->name('module2.screening.run');

        Route::get('/approval', [EligibilityApprovalController::class, 'approvalIndex'])->name('module2.approval.index');
        Route::get('/approval/{eligibilityId}/student', [EligibilityApprovalController::class, 'studentDetail'])->name('module2.approval.student');
        Route::get('/approval/{eligibilityId}/justification', [EligibilityApprovalController::class, 'justificationForm'])->name('module2.approval.justification');
        Route::post('/approval/{eligibilityId}/decide', [EligibilityApprovalController::class, 'decide'])->name('module2.approval.decide');
        Route::post('/approval/bulk-approve', [EligibilityApprovalController::class, 'bulkApprove'])->name('module2.approval.bulk-approve');
        Route::post('/approval/notify', [EligibilityApprovalController::class, 'confirmAndNotify'])->name('module2.approval.notify');
        Route::post('/approval/{eligibilityId}/resend', [EligibilityApprovalController::class, 'resendNotification'])->name('module2.approval.resend');
    });

    Route::middleware('role:Student')->group(function () {
        Route::get('/student/change-password', [UserController::class, 'changePasswordForm'])->name('module2.student.password');
        Route::post('/student/change-password', [UserController::class, 'updatePassword'])->name('module2.student.password.update');
        Route::get('/student/profile', [UserController::class, 'profileForm'])->name('module2.student.profile');
        Route::post('/student/profile', [UserController::class, 'updateProfile'])->name('module2.student.profile.update');
    });

    Route::middleware('role:PETAKOM Advisor')->group(function () {
        Route::get('/approved-list', [EligibilityApprovalController::class, 'approvedList'])->name('module2.approved.index');
    });

    Route::middleware('role:Admin,TD HEPA')->group(function () {
        Route::get('/reports', [ReportController::class, 'module2Reports'])->name('module2.reports.index');
    });
});

/*
|--------------------------------------------------------------------------
| MODULE 3: Token Generation & Management
|--------------------------------------------------------------------------
*/
Route::prefix('module3')->middleware('auth')->group(function () {
    Route::middleware('role:TD HEPA')->group(function () {
        Route::get('/tokens', [TokenGenerateController::class, 'tokenGenerationView'])
            ->name('module3.token.index');
        Route::post('/tokens', [TokenGenerateController::class, 'storeGeneratedToken'])
            ->name('module3.token.store');
        Route::patch('/tokens/{token}', [TokenGenerateController::class, 'updateGeneratedToken'])
            ->name('module3.token.update');
    });

    Route::get('/tokens/monitoring', [TokenGenerateController::class, 'tokenMonitoringView'])
        ->middleware('role:Admin')
        ->name('module3.token.monitoring');
    Route::patch('/tokens/monitoring/settings', [TokenGenerateController::class, 'updateTokenSettings'])
        ->middleware('role:Admin')
        ->name('module3.token.settings.update');
    Route::post('/tokens/verify-notify', [TokenGenerateController::class, 'verifyAndNotifyTokens'])
        ->middleware('role:Admin')
        ->name('module3.token.verify-notify');
    Route::get('/tokens/advisor', [TokenGenerateController::class, 'advisorTokenList'])
        ->middleware('role:PETAKOM Advisor')
        ->name('module3.token.advisor');
});

/*
|==========================================================================
| MODULE 4: Token Redemption, Validation & Reporting (login required)
|==========================================================================
*/
Route::prefix('module4')->middleware('auth')->group(function () {

    // Student (Yellow Theme)
    Route::get('/student/redemption/{userId?}', [TokenController::class, 'studentView'])
        ->middleware('role:Student')
        ->name('student.redemption');

    // PETAKOM Mart Vendor (Green Theme)
    Route::middleware('role:PETAKOM Mart')->group(function () {
        Route::get('/petakom/redemption', [TokenController::class, 'petakomRedemptionView'])
            ->name('petakom.redemption');
        Route::post('/petakom/redemption/process', [TokenController::class, 'processRedemption'])
            ->name('petakom.process');
        Route::get('/petakom/transactions', [TokenController::class, 'petakomTransactionView'])
            ->name('petakom.transactions');
    });

    // TD HEPA & PETAKOM Advisor (Orange Theme)
    Route::get('/tdhepa/logs', [TokenController::class, 'tdhepaLogsView'])
        ->middleware('role:TD HEPA')
        ->name('tdhepa.logs');

    // Faculty Administrator (Navy Blue Theme)
    Route::get('/admin/monitoring', [TokenController::class, 'adminMonitoringView'])
        ->middleware('role:Admin')
        ->name('admin.monitoring');

    // Reports (Accessible to all roles that have the sidebar link)
    Route::middleware('role:Student,PETAKOM Mart,TD HEPA,Admin')->group(function () {
        Route::get('/reports/redemption', [ReportController::class, 'redemptionReport'])
            ->name('reports.redemption');
        Route::get('/reports/redemption/export', [ReportController::class, 'redemptionExport'])
            ->name('reports.redemption.export');
    });
});