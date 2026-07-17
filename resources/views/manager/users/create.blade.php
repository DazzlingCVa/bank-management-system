@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h4>Add Customer</h4>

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

                <form action="{{ route('manager.users.store') }}" method="POST">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Employee ID</label>

                            <input type="text" name="employee_id" class="form-control" value="{{ old('employee_id') }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Customer Name</label>

                            <input type="text" name="name" class="form-control" value="{{ old('name') }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Username</label>

                            <input type="text" name="username" class="form-control" value="{{ old('username') }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Email</label>

                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Mobile</label>

                            <input type="text" name="mobile" class="form-control" value="{{ old('mobile') }}">

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Opening Balance</label>

                            <input type="number" name="balance" class="form-control" value="{{ old('balance') }}">

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Bank</label>

                            <select name="bank_id" id="bank_id" class="form-select">

                                <option value="">Select Bank</option>

                                @foreach($banks as $bank)

                                    <option value="{{ $bank->id }}">
                                        {{ $bank->bank_name }}
                                    </option>

                                @endforeach

                            </select>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Branch</label>

                            <select name="branch_id" id="branch_id" class="form-select">

                                <option value="">Select Branch</option>

                            </select>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Status</label>

                            <select name="status" class="form-select">

                                <option value="Active">Active</option>

                                <option value="Inactive">Inactive</option>

                            </select>

                        </div>

                    </div>

                    <div class="mt-3">

                        <button type="submit" class="btn btn-success">

                            Save Customer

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