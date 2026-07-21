<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaction;
use Illuminate\Support\Facades\Hash;

class WithdrawController extends Controller
{
    public function index($id)
    {
        $user = User::findOrFail($id);

        return view('manager.withdraw.index', compact('user'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'pin' => 'required|digits:4',
        ]);

        $user = User::findOrFail($id);

        if (!Hash::check($request->pin, $user->pin)) {
            return back()
                ->withInput()
                ->with('error', 'Invalid Transaction PIN');
        }

        $balanceBefore = $user->balance;

        // Check available balance
        if ($request->amount <= $balanceBefore) {

            $balanceAfter = $balanceBefore - $request->amount;

            $user->update([
                'balance' => $balanceAfter
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'transaction_type' => 'Withdraw',
                'amount' => $request->amount,
                'balance_before' => $balanceBefore,
                'balance_after' => $balanceAfter,
                'reference_number' => 'TXN' . time(),
                'remarks' => 'Cash Withdraw',
                'transaction_date' => now(),
            ]);

            return redirect()
                ->route('manager.users.index')
                ->with('success', 'Amount Withdrawn Successfully');

        } else {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Insufficient Balance');

        }
    }
}