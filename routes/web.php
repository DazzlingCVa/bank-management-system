<?php

use App\Http\Controllers\Auth\LoginController as LoginController;
use App\Http\Controllers\Auth\PinController as PinController;
use App\Http\Controllers\Manager\DashboardController as DashboardController;
use App\Http\Controllers\Manager\UsersController;
use Illuminate\Support\Facades\Route;



Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.check');

Route::get('/set-pin/{id}', [PinController::class, 'create'])->name('pin.create');
Route::post('/set-pin', [PinController::class, 'store'])->name('pin.store');
Route::get('/verify-pin/{id}', [PinController::class, 'verify'])->name('pin.verify');
Route::post('/verify-pin', [PinController::class, 'check'])->name('pin.check');


Route::prefix('manager')->name('manager.')->group(function () {

    // Route::get('/dashboard', [DashboardController::class, 'index'])
    //     ->name('dashboard');

    Route::get('/users', [UsersController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UsersController::class, 'create'])
        ->name('users.create');

    Route::get('/deposit', function () {
        return "Deposit Module";
    })->name('deposit');

    Route::get('/withdraw', function () {
        return "Withdraw Module";
    })->name('withdraw');

    Route::get('/transactions', function () {
        return "Transaction History";
    })->name('transactions');

    Route::get('/change-pin', function () {
        return "Change PIN";
    })->name('pin.change');

});


Route::get('/logout', function () {

    session()->flush();

    return redirect()->route('login');

})->name('logout');