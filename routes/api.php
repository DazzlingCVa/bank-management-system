<?php

use App\Http\Controllers\BankController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;



Route::get('/index', [MainController::class, 'index']);
Route::post('/store', [MainController::class, 'store']);

Route::get('/bank/index', [BankController::class, 'index']);
Route::post('/bank/store', [BankController::class, 'store']);

Route::get('/branch/index', [BranchController::class, 'index']);
Route::post('/branch/store', [BranchController::class, 'store']);
