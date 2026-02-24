<?php

use App\Http\Controllers\OwnerController;

Route::resource('owners', OwnerController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
