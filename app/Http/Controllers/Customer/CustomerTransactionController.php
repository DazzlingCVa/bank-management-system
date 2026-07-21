<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class CustomerTransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')
            ->where('user_id', session('user_id'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'customer.transactions.index',
            compact('transactions')
        );
    }
}