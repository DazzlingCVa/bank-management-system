<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Transaction;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = User::where('role', 'customer')->count();

        $manager = User::find(session('user_id'));

        $totalBalance = $manager->balance;

        $totalDeposit = Transaction::where('user_id', $manager->id)
            ->where('transaction_type', 'Deposit')
            ->count();

        $totalWithdraw = Transaction::where('user_id', $manager->id)
            ->where('transaction_type', 'Withdraw')
            ->count();

        $data = User::where('role', 'customer')->paginate(10);

        // $totalBalance = User::where('role', 'manager')->get('balance');
        // $totalDeposit = Transaction::where('transaction_type', 'Deposit')->sum('amount');

        // $totalWithdraw = Transaction::where('transaction_type', 'Withdraw')->sum('amount');

        return view('manager.dashboard', compact(
            'totalCustomers',
            'totalBalance',
            'totalDeposit',
            'totalWithdraw',
            'data'
        ));
    }
}