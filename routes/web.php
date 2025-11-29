<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('auth.login');
})->name('login');

Route::get('/debug', function () {
    return response()->json(Auth::user());
})->middleware('auth');


Route::get('/choose-dashboard', function () {
    return view('choose-dashboard');
})->middleware('auth')->name('choose-dashboard');

// Dashboard kasir
Route::middleware(['auth', RoleMiddleware::class . ':kasir'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Dashboard User
Route::middleware(['auth', RoleMiddleware::class . ':user'])->group(function () {
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');
});

// Transactions
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
    Route::get('/transactions/{id}/edit-status', [TransactionController::class, 'editStatus'])->name('transactions.edit-status');
Route::put('/transactions/{id}', [TransactionController::class, 'updateStatus'])->name('transactions.update-status');

require __DIR__ . '/auth.php';