<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/debug', function () {
    return response()->json(Auth::user());
})->middleware('auth');


Route::get('/choose-dashboard', function () {
    return view('choose-dashboard');
})->middleware('auth')->name('choose-dashboard');


Route::middleware(['auth', RoleMiddleware::class . ':kasir'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', RoleMiddleware::class . ':user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
});

require __DIR__ . '/auth.php';