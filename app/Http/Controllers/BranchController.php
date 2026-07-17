<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;

class BranchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $data = Branch::all();
        return response()->json(["status" => true, "data" => $data]);
    }
    public function store(Request $request)
    {
        //
        $valid = $request->validate([
            'bank_id' => 'required',
            'branch_name' => 'required',
            'branch_code' => 'required|unique:branches',
            'ifsc_code' => 'required|unique:branches',
            'manager_name' => 'required',
            'phone' => 'required|digits:10',
            'email' => 'required|email|unique:branches',
            'city' => 'required',
            'address' => 'required',
            'status' => 'required',
        ]);
        Branch::create($valid);
        return response()->json(["status" => true, "msg" => "Data Created Sucessfully"]);
    }

}
