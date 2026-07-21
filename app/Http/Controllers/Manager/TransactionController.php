<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;


class TransactionController extends Controller
{

    public function index(Request $request)
    {
        // Logged in Manager
        $manager = User::find(session('user_id'));

        $employees = User::Where('bank_id', $manager->bank_id)->get();

        $transactions = Transaction::with('user')
            ->whereHas('user', function ($query) use ($manager, $request) {

                $query->where('user_id', $manager->id);

                if ($request->employee_id) {
                    $query->where('user_id', $request->employee_id);
                }
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'manager.transactions.index',
            compact('transactions', 'employees')
        );
    }
}