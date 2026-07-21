<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $customer = User::with(['bank', 'branch'])
                        ->findOrFail(session('user_id'));

        $totalBalance = $customer->balance;

        $totalDeposit = Transaction::where('user_id', $customer->id)
            ->where('transaction_type', 'Deposit')
            ->count();

        $totalWithdraw = Transaction::where('user_id', $customer->id)
            ->where('transaction_type', 'Withdraw')
            ->count();

        $data = Transaction::where('user_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('customer.dashboard', compact(
            'customer',
            'totalBalance',
            'totalDeposit',
            'totalWithdraw',
            'data'
        ));
    }
}