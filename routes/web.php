<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;


Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');



// Login
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in']);
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);

Route::get('login', [AuthController::class, 'redirectToKeycloak']);


// logut
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');



