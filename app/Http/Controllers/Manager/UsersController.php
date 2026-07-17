<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Bank;
use App\Models\Branch;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    /**
     * Customer List
     */
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = User::with('bank', 'branch')->
            where('role', 'customer')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('employee_id', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('mobile', 'like', "%{$search}%");
                });
            })
            ->Paginate(10)
            ->withQueryString();
        return view('manager.users.index', compact('data'));
    }

    /**
     * Add Customer Form
     */
    public function create()
    {
        $banks = Bank::where('status', 'Active')->get();
        $branches = Branch::where('status', 'Active')->get();
        return view('manager.users.create', compact('banks', 'branches'));
    }

    /**
     * Save Customer
     */
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|unique:users',
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|digits:10',
            'bank_id' => 'required',
            'branch_id' => 'required',
            'balance' => 'required|numeric|min:0'
        ]);

        User::create([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role' => 'customer',
            'account_number' => rand(1000000000, 9999999999),
            'bank_id' => $request->bank_id,
            'branch_id' => $request->branch_id,
            'pin' => 0,
            'balance' => $request->balance,
            'status' => 'Active'
        ]);

        return redirect()
            ->route('manager.users.index')
            ->with('success', 'Customer Added Successfully');
    }

    /**
     * Edit Customer
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $banks = Bank::all();
        $branches = Branch::all();
        return view(
            'manager.users.edit',
            compact('user', 'banks', 'branches')
        );
    }

    /**
     * Update Customer
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'employee_id' =>
                'required|unique:users,employee_id,' . $id,
            'name' => 'required',
            'username' =>
                'required|unique:users,username,' . $id,
            'email' =>
                'required|email|unique:users,email,' . $id,
            'mobile' => 'required|digits:10',
            'bank_id' => 'required',
            'branch_id' => 'required',
            'balance' => 'required|numeric|min:0'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'bank_id' => $request->bank_id,
            'branch_id' => $request->branch_id,
            'balance' => $request->balance,
            'status' => $request->status
        ]);

        return redirect()
            ->route('manager.users.index')
            ->with('success', 'Customer Updated Successfully');
    }

    /**
     * Delete Customer
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'Inactive';
        $user->save();

        return redirect()
            ->route('manager.users.index')
            ->with('success', 'Customer Inactivated Successfully');
    }

    public function getBranches($bank_id)
    {
        $branches = Branch::where('bank_id', $bank_id)
            ->where('status', 'Active')
            ->get();

        return response()->json($branches);
    }
}