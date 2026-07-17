<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with('user')
                            ->latest()
                            ->paginate(10)
                            ->withQueryString();

        return view(
            'manager.transactions.index',
            compact('transactions')
        );
    }
}