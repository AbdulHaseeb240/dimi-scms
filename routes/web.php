<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
// use App\Http\Controllers\{
//     RoleController,
//     UserController,

// };
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;


Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Apply the 'auth' and 'auth.role' middleware for role-based and authentication checks
Route::group(['middleware' => ['auth']], function () {  // Use the role you want to restrict access to
    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Role-related routes
    Route::resource('roles', RoleController::class);

    // Users
    Route::get('user_form', [UserController::class, 'user_form'])->name('user_form');
    Route::post('add_user', [UserController::class, 'add_user']);
    Route::get('user_edit/{id}', [UserController::class, 'edit_user']);
    Route::post('update_user/{id}', [UserController::class, 'update_user']);
    Route::get('user_list', [UserController::class, 'user_list']);
});
