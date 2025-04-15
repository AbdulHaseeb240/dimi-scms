<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PetrolPriceController;


Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in'])->name('sign_in');
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);
Route::get('login', [AuthController::class, 'redirectToKeycloak'])->name('login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('petrol-price/list',[PetrolPriceController::class,'index'])->name('petrol-price.list');
Route::post('petrol-price/store',[PetrolPriceController::class,'store'])->name('petrol-price.store');

    // Role-related routes
    Route::resource('roles', RoleController::class);

    // Users
    Route::get('user_form', [UserController::class, 'user_form'])->name('user_form');
    Route::post('add_user', [UserController::class, 'add_user'])->name('add_user');
    Route::get('user_edit/{id}', [UserController::class, 'edit_user'])->name('edit_user');
    Route::post('update_user/{id}', [UserController::class, 'update_user'])->name('update_user');
    Route::get('user_list', [UserController::class, 'user_list'])->name('user_list');
});
