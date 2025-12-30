<?php

use Illuminate\Support\Facades\Route;


Route::redirect('/', '/transaction');
Route::resource('category', App\Http\Controllers\CategoryController::class);
Route::post('category/search', [App\Http\Controllers\CategoryController::class, 'search'])->name('category.search');

Route::resource('transaction', App\Http\Controllers\TransactionController::class);
Route::post('transaction/search', [App\Http\Controllers\TransactionController::class, 'search'])->name('transaction.search');