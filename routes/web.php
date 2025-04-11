<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Finance\FinanceController;

Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

// Login Routes
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in']);
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Finance Routes
Route::get('/finance_permission', [FinanceController::class, 'create'])->name('finance.permission');
Route::post('/finance_permission', [FinanceController::class, 'create'])->name('finance.permission');
Route::get('/clients', [FinanceController::class, 'getCountryClients'])->name('clients');
Route::get('/client-departments', [FinanceController::class, 'getClientDepartments'])->name('client.departments');

Route::get('/hierLevels', [FinanceController::class, 'getClientHierLevels'])->name('hier.levels');
