<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\{DashboardController, UserController, RoleController, PermissionController, MenuController, PetrolPriceController, TrainingController};




// php artisan permission:cache-reset


// Route::get('/spaite-cache', [AuthController::class, 'sign_in']);
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Switch Role
Route::post('/switch-role', [RoleController::class, 'switchRole'])->middleware('auth')->name('switch.role');
Route::get('/select-role', [RoleController::class, 'showRoleSelection'])->middleware('auth')->name('select.role');
Route::post('/select-role', [RoleController::class, 'storeRoleSelection'])->middleware('auth')->name('store.role');

// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::group(['middleware' => ['auth', 'role.permission']], function () {  // Use the role you want to restrict access to

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-related routes
    Route::resource('roles', RoleController::class);


    // Permission
    Route::resource('permissions', PermissionController::class);

    //Menus
    Route::resource('menus', MenuController::class);

    // Users
    Route::resource('users', UserController::class);

    // Fuel Prices
    Route::resource('petrol-price', PetrolPriceController::class);


    // TARBIYAT
    Route::resource('training', TrainingController::class);
    Route::post('training/update-status', [TrainingController::class, 'update_status'])->name('training.update_status');
    Route::get('training/show', [TrainingController::class, 'show'])->name('training.show');


});
