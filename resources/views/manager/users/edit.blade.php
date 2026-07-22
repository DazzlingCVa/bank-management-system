@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-warning text-dark">

                <h4>Edit Customer</h4>

            </div>

            <div class="card-body">

                @if ($errors->any())

                    <div class="alert alert-danger">

                        <ul class="mb-0">

                            @foreach ($errors->all() as $error)

                                <li>{{ $error }}</li>

                            @endforeach

                        </ul>

                    </div>

                @endif

                <form action="{{ route('manager.users.update', $user->id) }}" method="POST">

                    @csrf

                    @method('PUT')

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Employee ID</label>

                            <input type="text" name="employee_id" class="form-control"
                                value="{{ old('employee_id', $user->employee_id) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Customer Name</label>

                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Username</label>

                            <input type="text" name="username" class="form-control"
                                value="{{ old('username', $user->username) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Email</label>

                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Mobile</label>

                            <input type="text" name="mobile" class="form-control"
                                value="{{ old('mobile', $user->mobile) }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Balance</label>

                            <input type="number" step="0.01" name="balance" class="form-control"
                                value="{{ old('balance', $user->balance) }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Bank</label>

                            <input type="text" class="form-control" value="{{ $bank->bank_name }}" readonly>

                            <input type="hidden" name="bank_id" value="{{ $bank->id }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Branch</label>

                            <select name="branch_id" class="form-select">

                                @foreach($branches as $branch)

                                    <option value="{{ $branch->id }}" {{ $user->branch_id == $branch->id ? 'selected' : '' }}>

                                        {{ $branch->branch_name }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="Active" {{ $user->status == 'Active' ? 'selected' : '' }}>

                                    Active

                                </option>

                                <option value="Inactive" {{ $user->status == 'Inactive' ? 'selected' : '' }}>

                                    Inactive

                                </option>

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Role</label>

                            <select name="role" class="form-select">
                                <option value="">Select Role</option>
                                <option value="manager" {{ $user->role == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="customer" {{ $user->role == 'customer' ? 'selected' : '' }}>Customer</option>
                            </select>

                        </div>


                    </div>

                    <div class="mt-4">

                        <button type="submit" class="btn btn-warning">

                            Update Customer

                        </button>

                        <a href="{{ route('manager.users.index') }}" class="btn btn-secondary">

                            Back

                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection