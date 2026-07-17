<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;

class DepositController extends Controller
{
    public function index($id)
    {
        $user = User::findOrFail($id);

        return view('manager.deposit.index', compact('user'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1'
        ]);

        $user = User::findOrFail($id);

        $balanceBefore = $user->balance;

        $balanceAfter = $balanceBefore + $request->amount;

        $user->update([
            'balance' => $balanceAfter
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'transaction_type' => 'Deposit',
            'amount' => $request->amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'reference_number' => 'TXN' . time(),
            'remarks' => 'Cash Deposit',
            'transaction_date' => now(),
        ]);

        return redirect()
            ->route('manager.users.index')
            ->with('success', 'Amount Deposited Successfully');
    }
}