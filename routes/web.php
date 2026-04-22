<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CategoryController;

Route::get('/', [BerandaController::class, 'index']);
Route::resource('categories', CategoryController::class);
Route::get('/admin', [NewsController::class, 'index']);

