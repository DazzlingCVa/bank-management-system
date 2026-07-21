<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\Hash;

class CustomerDepositController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(session('user_id'));

        return view('customer.deposit.index', compact('user'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'pin' => 'required|digits:4'
        ]);

        $user = User::findOrFail(session('user_id'));

        if (!Hash::check($request->pin, $user->pin)) {
            return back()
                ->withInput()
                ->with('error', 'Invalid Transaction PIN');
        }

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
            ->route('customer.dashboard')
            ->with('success', 'Amount Deposited Successfully');
    }
}