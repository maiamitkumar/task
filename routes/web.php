<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [CustomersController::class, 'index'])->name('outputs.index');
Route::get('/reset', [CustomersController::class, 'reset'])->name('outputs.reset');
