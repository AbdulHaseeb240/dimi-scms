<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\FinanceController;

Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::group(['middleware' => ['auth']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('roles', RoleController::class);

    Route::get('user_form', [UserController::class, 'user_form'])->name('user_form');
    Route::post('add_user', [UserController::class, 'add_user'])->name('add_user');
    Route::get('user_edit/{id}', [UserController::class, 'edit_user'])->name('edit_user');
    Route::post('update_user/{id}', [UserController::class, 'update_user'])->name('update_user');
    Route::get('user_list', [UserController::class, 'user_list'])->name('user_list');

    Route::get('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::post('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::get('/clients', [FinanceController::class, 'getCountryClients'])->name('clients');
    Route::get('/client-departments', [FinanceController::class, 'getClientDepartments'])->name('client.departments');
    Route::get('/hierLevels', [FinanceController::class, 'getClientHierLevels'])->name('hier.levels');
    Route::get('/orgHierDetail', [FinanceController::class, 'orgHierDetail'])->name('org.hier.detail');
    Route::get('/selection', [FinanceController::class, 'loadSelection'])->name('load.selection');
    Route::get('taqaruri', [FinanceController::class, 'countryTaqaruri'])->name('taqaruri');
    Route::get('/get-selection-options', [FinanceController::class, 'getSelectionOptions'])->name('get.selection.options');
});
