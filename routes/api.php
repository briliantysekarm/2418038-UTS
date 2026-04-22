<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
//endpoint untuk news
Route::resource('/news', NewsController::class);
// Dijabarkan jadi seperti ini:
// Route::get('/news', [NewsController::class, 'index']);
// Route::post('/news', [NewsController::class, 'store']);
// Route::get('/news/{id}', [NewsController::class, 'show']);
// Route::put('/news/{id}', [NewsController::class, 'update']);
// Route::delete('/news/{id}', [NewsController::class, 'destroy']);
