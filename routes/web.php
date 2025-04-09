<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\PetrolPriceController;


Route::get('dashboard', [AuthController::class, 'dashboard'])->name('dashboard');



// Login
Route::get('/', [AuthController::class, 'sign_in']);
Route::get('sign-in', [AuthController::class, 'sign_in']);
Route::get('/callback', [AuthController::class, 'handleProviderCallback']);

Route::get('login', [AuthController::class, 'redirectToKeycloak']);


// logut
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/petrol-price/create',[PetrolPriceController::class,'create'])->name('petrol-price.create');
Route::post('/petrol-price/store',[PetrolPriceController::class,'store'])->name('petrol-price.store');

