<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PinController extends Controller
{
    /**
     * Show Set PIN Page
     */
    public function create($id)
    {
        $user = User::findOrFail($id);

        return view('auth.set-pin', compact('user'));
    }

    /**
     * Save PIN
     */
    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'pin' => 'required|digits:4',
            'confirm_pin' => 'required|same:pin'
        ]);

        $user = User::findOrFail($request->id);

        $user->pin = Hash::make($request->pin);
        $user->save();

        return redirect()->route('pin.verify', $user->id)
            ->with('success', 'PIN created successfully. Please login.');
    }

    /**
     * Show Verify PIN Page
     */
    public function verify($id)
    {
        $user = User::findOrFail($id);

        return view('auth.verify-pin', compact('user'));
    }

    /**
     * Verify PIN
     */
    public function check(Request $request)
    {
        $request->validate([
            'id' => 'required',
            'pin' => 'required|digits:4'
        ]);

        $user = User::findOrFail($request->id);

        if (!Hash::check($request->pin, $user->pin)) {

            return back()->with('error', 'Invalid PIN.');

        }

        // Store Session
        session([
            'user_id' => $user->id,
            'role' => $user->role,
            'username' => $user->username,
            'name' => $user->name
        ]);

        // Redirect based on role
        if ($user->role == 'manager') {

            return redirect()->route('manager.dashboard');

        }

        return redirect()->route('customer.dashboard');
    }
}