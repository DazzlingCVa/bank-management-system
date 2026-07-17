<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class ChangePinController extends Controller
{
    public function index($id)
    {
        $user = User::findOrFail($id);

        return view('manager.pin.index', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'current_pin' => 'required|digits:4',
            'new_pin' => 'required|digits:4|different:current_pin',
            'confirm_pin' => 'required|same:new_pin',
        ]);

        $user = User::findOrFail($id);

        if (!Hash::check($request->current_pin, $user->pin)) {
            return back()->with('error', 'Current PIN is incorrect.');
        }

        $user->update([
            'pin' => Hash::make($request->new_pin),
        ]);

        return redirect()
            ->route('manager.users.index')
            ->with('success', 'PIN Changed Successfully.');
    }
}