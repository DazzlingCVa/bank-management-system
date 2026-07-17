<?php

use App\Http\Controllers\Auth\LoginController as LoginController;
use App\Http\Controllers\Auth\PinController as PinController;

use App\Http\Controllers\Manager\ChangePinController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\DepositController;
use App\Http\Controllers\Manager\ReceiptController;
use App\Http\Controllers\Manager\TransactionController;
use App\Http\Controllers\Manager\UsersController;
use App\Http\Controllers\Manager\WithdrawController;
use Illuminate\Support\Facades\Route;



Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.check');

Route::get('/set-pin/{id}', [PinController::class, 'create'])->name('pin.create');
Route::post('/set-pin', [PinController::class, 'store'])->name('pin.store');
Route::get('/verify-pin/{id}', [PinController::class, 'verify'])->name('pin.verify');
Route::post('/verify-pin', [PinController::class, 'check'])->name('pin.check');


Route::prefix('manager')->name('manager.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/users', [UsersController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UsersController::class, 'create'])
        ->name('users.create');

    Route::post('/users/store', [UsersController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{id}/edit', [UsersController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{id}', [UsersController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{id}', [UsersController::class, 'destroy'])
        ->name('users.destroy');

    Route::get('/deposit/{id}', [DepositController::class, 'index'])
        ->name('deposit.index');

    Route::post('/deposit/{id}', [DepositController::class, 'store'])
        ->name('deposit.store');

    Route::get('/withdraw/{id}', [WithdrawController::class, 'index'])
        ->name('withdraw.index');

    Route::post('/withdraw/{id}', [WithdrawController::class, 'store'])
        ->name('withdraw.store');

    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions');

    Route::get('/receipt/{id}', [ReceiptController::class, 'download'])
        ->name('receipt.download');

    Route::get('/change-pin/{id}', [ChangePinController::class, 'index'])
        ->name('pin.index');

    Route::post('/change-pin/{id}', [ChangePinController::class, 'update'])
        ->name('pin.update');

});

Route::get('/get-branches/{bank_id}', [UsersController::class, 'getBranches'])
    ->name('manager.users.branches');

Route::get('/logout', function () {

    session()->flush();

    return redirect()->route('login');

})->name('logout');