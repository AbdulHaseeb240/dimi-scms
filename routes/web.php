<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
<<<<<<< HEAD
use App\Http\Controllers\{DashboardController, UserController, RoleController, PermissionController, MenuController, PetrolPriceController, TrainingController};

=======
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\FinanceController;
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461



// php artisan permission:cache-reset


// Route::get('/spaite-cache', [AuthController::class, 'sign_in']);
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

<<<<<<< HEAD



// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::group(['middleware' => ['auth']], function () {  // Use the role you want to restrict access to
// web.php
    Route::get('/select-role', [RoleController::class, 'showRoleSelection'])->name('select.role');
    Route::post('/select-role', [RoleController::class, 'storeRoleSelection'])->name('store.role');

    // DASHBOARD
=======
Route::group(['middleware' => ['auth']], function () {
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('roles', RoleController::class);
    // Switch Role
    Route::post('/switch-role', [RoleController::class, 'switchRole'])->middleware('auth')->name('switch.role');

    // Permission
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('permissions/{id}', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::post('update_permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');

    //Menus
    Route::resource('menus', MenuController::class);

    Route::get('user_form', [UserController::class, 'user_form'])->name('user_form');
    Route::post('add_user', [UserController::class, 'add_user'])->name('add_user');
    Route::get('user_edit/{id}', [UserController::class, 'edit_user'])->name('edit_user');
    Route::post('update_user/{id}', [UserController::class, 'update_user'])->name('update_user');
    Route::get('user_list', [UserController::class, 'user_list'])->name('user_list');

<<<<<<< HEAD


    // Fuel Prices
    Route::resource('petrol-price', PetrolPriceController::class);


    // TARBIYAT
    Route::resource('training', TrainingController::class);
    Route::post('training/update-status', [TrainingController::class, 'update_status'])->name('training.update_status');
    Route::get('training/show', [TrainingController::class, 'show'])->name('training.show');


=======
    Route::get('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::post('/finance_permission_create', [FinanceController::class, 'create'])->name('finance.permission');
    Route::get('/clients', [FinanceController::class, 'getCountryClients'])->name('clients');
    Route::get('/client-departments', [FinanceController::class, 'getClientDepartments'])->name('client.departments');
    Route::get('/hierLevels', [FinanceController::class, 'getClientHierLevels'])->name('hier.levels');
    Route::get('/orgHierDetail', [FinanceController::class, 'orgHierDetail'])->name('org.hier.detail');
    Route::get('/selection', [FinanceController::class, 'loadSelection'])->name('load.selection');
    Route::get('taqaruri', [FinanceController::class, 'countryTaqaruri'])->name('taqaruri');
    Route::get('/get-selection-options', [FinanceController::class, 'getSelectionOptions'])->name('get.selection.options');
>>>>>>> 0ddf5fb79d6afeda7eec5b2a4415fb3d1f718461
});
