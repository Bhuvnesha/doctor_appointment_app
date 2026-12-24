<?php

use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Home;
use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', [Home::class, 'index'])->name('home');
Route::get('/booking', [Home::class, 'booking'])->name('booking');

// Admin login/logout. Login attempts are additionally throttled inside
// LoginController (per email + IP).
Route::get('/admin/login', [LoginController::class, 'show'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('admin.login.store');
Route::post('/admin/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('admin.logout');

// Everything below requires a logged-in admin. The `test` practice CRUD
// lives here too so the emails/comments it lists are no longer public.
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [Home::class, 'dashboard'])->name('admin.dashboard');
    Route::resource('admin/departments', DepartmentController::class);
    Route::resource('test', TestController::class);
});
