<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;



Route::get('/index', [MainController::class, 'index']);
Route::post('/store', [MainController::class, 'store']);
