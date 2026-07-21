<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class CustomerChangePinController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(session('user_id'));

        return view('customer.pin.index', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'current_pin' => 'required|digits:4',
            'new_pin' => 'required|digits:4|different:current_pin',
            'confirm_pin' => 'required|same:new_pin',
        ]);

        $user = User::findOrFail(session('user_id'));

        if (!Hash::check($request->current_pin, $user->pin)) {
            return back()->with('error', 'Current PIN is incorrect.');
        }

        $user->update([
            'pin' => Hash::make($request->new_pin),
        ]);

        return redirect()
            ->route('customer.dashboard')
            ->with('success', 'PIN Changed Successfully.');
    }
}