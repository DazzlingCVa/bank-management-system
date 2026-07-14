<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class MainController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $data = User::all();
        return response()->json(["status" => true, "data" => $data]);
    }
    public function store(Request $request)
    {
        //
        $valid = $request->validate([
            'employee_id' => 'required|unique:users',
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|digits:10',
            'role' => "required",
            'account_number' => "required",
            'bank_id' => 'required',
            'branch_id' => 'required',
            'pin' => "required",
            'balance' => 'required|numeric|min:0',
            'status' => 'required'
        ]);
        User::create($valid);
        return response()->json(["status" => true, "msg" => "Data Created Sucessfully"]);
    }

}
