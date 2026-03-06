<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;

Route::get('/', [BlogController::class, 'home']);
Route::get('/about', [BlogController::class, 'about']);
Route::get('/blogs', [BlogController::class, 'blogs']);
Route::get('/post', [BlogController::class, 'post']);