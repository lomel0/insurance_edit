<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\OwnerController;

Auth::routes();

Route::resource('owners', OwnerController::class);
Route::resource('cars', CarController::class);
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
