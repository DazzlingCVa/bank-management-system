<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    /**
     * Display Login Page
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Check Username
     */
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required'
        ]);

        $user = User::where('username', $request->username)
            ->where('status', 'Active')
            ->first();

        if (!$user) {

            return back()
                ->withInput()
                ->with('error', 'Invalid Username.');

        }

        /*
        First Time Login
        */

        if (empty($user->pin)) {

            return redirect()->route('pin.create', $user->id);

        }

        /*
        Existing User
        */

        return redirect()->route('pin.verify', $user->id);

    }
}