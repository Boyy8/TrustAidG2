<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserManagement\AuthController;   // <-- add this

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login-user', function () {
    return view('UserManagement.LoginUser');
})->name('login');

Route::post('/login-user', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
