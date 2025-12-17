<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserInformationController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as FrameworkVerifyCsrfToken;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/p/{slug}', [HomeController::class, 'show'])->name('product.show');

// Tracking endpoint
Route::post('/track', [UserInformationController::class, 'store'])
    ->withoutMiddleware([FrameworkVerifyCsrfToken::class])
    ->name('track');

// Admin Authentication routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin: User Information management (Protected by admin middleware)
Route::middleware(['admin'])->group(function () {
    Route::get('/admin/userinfo', [UserInformationController::class, 'index'])->name('userinfo.index');
    Route::delete('/admin/userinfo/{userInformation}', [UserInformationController::class, 'destroy'])->name('userinfo.destroy');
    Route::delete('/admin/userinfo/delete-all', [UserInformationController::class, 'deleteAll'])->name('userinfo.deleteAll');
});
