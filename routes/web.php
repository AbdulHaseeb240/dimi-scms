<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\{DashboardController,UserController ,RoleController};


Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Finance Routes
Route::get('/finance_permission', [FinanceController::class, 'create'])->name('finance.permission');
Route::post('/finance_permission', [FinanceController::class, 'create'])->name('finance.permission');
Route::get('/clients', [FinanceController::class, 'getCountryClients'])->name('clients');
Route::get('/client-departments', [FinanceController::class, 'getClientDepartments'])->name('client.departments');

// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::group(['middleware' => ['auth']], function () {  // Use the role you want to restrict access to
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-related routes
    Route::resource('roles', RoleController::class);

    // Users
    Route::get('user_form', [UserController::class, 'user_form'])->name('user_form');
    Route::post('add_user', [UserController::class, 'add_user'])->name('add_user');
    Route::get('user_edit/{id}', [UserController::class, 'edit_user'])->name('edit_user');
    Route::post('update_user/{id}', [UserController::class, 'update_user'])->name('update_user');
    Route::get('user_list', [UserController::class, 'user_list'])->name('user_list');
});
