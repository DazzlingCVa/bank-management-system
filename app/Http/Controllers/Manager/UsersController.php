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
        $manager = User::find(session('user_id'));

        $data = User::with('bank', 'branch')->
            where('role', 'customer')
            ->where('bank_id', $manager->bank_id)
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
        $manager = User::findOrFail(session('user_id'));

        $bank = Bank::findOrFail($manager->bank_id);

        $branches = Branch::where('bank_id', $manager->bank_id)
            ->where('status', 'Active')
            ->get();

        return view('manager.users.create', compact('bank', 'branches'));
    }

    /**
     * Save Customer
     */
    public function store(Request $request)
    {

        $manager = User::findOrFail(session('user_id'));

        $request->validate([
            'employee_id' => 'required|unique:users',
            'name' => 'required',
            'username' => 'required|unique:users',
            'email' => 'required|email|unique:users',
            'mobile' => 'required|digits:10',
            'branch_id' => 'required',
            'role' => 'required',
            'balance' => 'required|numeric|min:0'
        ]);

        User::create([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'role' => $request->role,
            'account_number' => rand(1000000000, 9999999999),
            'bank_id' => $manager->bank_id,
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
        $manager = User::findOrFail(session('user_id'));
        $user = User::findOrFail($id);
        $bank = Bank::findOrFail($manager->bank_id);
        $branches = Branch::where('bank_id', $manager->bank_id)
            ->where('status', 'Active')
            ->get();
        return view(
            'manager.users.edit',
            compact('user', 'bank', 'branches')
        );
    }

    /**
     * Update Customer
     */
    public function update(Request $request, $id)
    {
        $manager = User::findOrFail(session('user_id'));

        $request->validate([
            'employee_id' =>
                'required|unique:users,employee_id,' . $id,
            'name' => 'required',
            'username' =>
                'required|unique:users,username,' . $id,
            'email' =>
                'required|email|unique:users,email,' . $id,
            'mobile' => 'required|digits:10',
            'branch_id' => 'required',
            'role' => 'required',
            'balance' => 'required|numeric|min:0'
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'employee_id' => $request->employee_id,
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'bank_id' => $manager->bank_id,
            'branch_id' => $request->branch_id,
            'balance' => $request->balance,
            'status' => $request->status,
            "role" => $request->role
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