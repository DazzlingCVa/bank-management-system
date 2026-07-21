<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController as LoginController;
use App\Http\Controllers\Auth\PinController as PinController;
use App\Http\Controllers\Customer\CustomerChangePinController;
use App\Http\Controllers\Customer\CustomerDashboardController;
//Manager Route
use App\Http\Controllers\Manager\ChangePinController;
use App\Http\Controllers\Manager\DashboardController;
use App\Http\Controllers\Manager\DepositController;
use App\Http\Controllers\Manager\ReceiptController;
use App\Http\Controllers\Manager\TransactionController;
use App\Http\Controllers\Manager\UsersController;
use App\Http\Controllers\Manager\WithdrawController;


// Customer Route
use App\Http\Controllers\Customer\CustomerDepositController;
use App\Http\Controllers\Customer\CustomerReceiptController;
use App\Http\Controllers\Customer\CustomerTransactionController;
use App\Http\Controllers\Customer\CustomerWithdrawController;



// Login Setup
Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.check');

//Pin Setup
Route::get('/set-pin/{id}', [PinController::class, 'create'])->name('pin.create');
Route::post('/set-pin', [PinController::class, 'store'])->name('pin.store');
Route::get('/verify-pin/{id}', [PinController::class, 'verify'])->name('pin.verify');
Route::post('/verify-pin', [PinController::class, 'check'])->name('pin.check');


// Manager Setup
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

    Route::get('transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/receipt/{id}', [ReceiptController::class, 'download'])
        ->name('receipt.download');

    Route::get('/change-pin/{id}', [ChangePinController::class, 'index'])
        ->name('pin.index');

    Route::post('/change-pin/{id}', [ChangePinController::class, 'update'])
        ->name('pin.update');

});


//Customer Setup
Route::prefix('customer')->name('customer.')->group(function () {

    Route::get('/dashboard', [CustomerDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/deposit', [CustomerDepositController::class, 'index'])
        ->name('deposit.index');

    Route::post('/deposit', [CustomerDepositController::class, 'store'])
        ->name('deposit.store');

    Route::get('/withdraw', [CustomerWithdrawController::class, 'index'])
        ->name('withdraw.index');

    Route::post('/withdraw', [CustomerWithdrawController::class, 'store'])
        ->name('withdraw.store');

    Route::get('/transactions', [CustomerTransactionController::class, 'index'])
        ->name('transactions');

    Route::get('/receipt/{id}', [CustomerReceiptController::class, 'download'])
        ->name('receipt.download');

    Route::get('/change-pin', [CustomerChangePinController::class, 'index'])
        ->name('pin.index');

    Route::post('/change-pin', [CustomerChangePinController::class, 'update'])
        ->name('pin.update');

});

//logut    
Route::get('/logout', function () {

    session()->flush();

    return redirect()->route('login');

})->name('logout');