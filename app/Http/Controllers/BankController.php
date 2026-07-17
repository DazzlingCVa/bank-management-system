<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $data = Bank::all();
        return response()->json(["status" => true, "data" => $data]);
    }
    public function store(Request $request)
    {
        //
        $valid = $request->validate([
            'bank_name' => 'required|string|max:100|unique:banks,bank_name',
            'bank_code' => 'required|string|max:20|unique:banks,bank_code',
            'ifsc_code' => 'required|string|max:20|unique:banks,ifsc_code',
            'head_office' => 'required|string|max:150',
            'email' => 'required|email|max:100|unique:banks,email',
            'phone' => 'required|digits:10',
            'status' => 'required|in:Active,Inactive',
        ]);
        Bank::create($valid);
        return response()->json(["status" => true, "msg" => "Data Created Sucessfully"]);
    }

}
