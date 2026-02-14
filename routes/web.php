<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ShoeController;

Route::get('/', fn () => redirect()->route('shoes.index'));

Route::resource('brands', BrandController::class);
Route::resource('categories', CategoryController::class);
Route::resource('shoes', ShoeController::class);
