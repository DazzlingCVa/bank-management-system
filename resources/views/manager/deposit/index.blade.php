@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">
                <h4>Deposit Amount</h4>
            </div>

            <div class="card-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('manager.deposit.store', $user->id) }}" method="POST">

                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Account Number</label>

                            <input type="text" class="form-control" value="{{ $user->account_number }}" readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Customer Name</label>

                            <input type="text" class="form-control" value="{{ $user->name }}" readonly>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Current Balance</label>

                            <input type="text" class="form-control" value="₹ {{ number_format($user->balance, 2) }}"
                                readonly>

                        </div>

                        <div class="col-md-6 mb-3">

                            <label class="form-label">Deposit Amount</label>

                            <input type="number" name="amount" class="form-control" placeholder="Enter Deposit Amount"
                                min="1" required>

                        </div>

                    </div>

                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#pinModal">

                        Deposit

                    </button>

                    <a href="{{ route('manager.users.index') }}" class="btn btn-secondary">

                        Back

                    </a>

                    <!-- PIN Modal -->

                    <div class="modal fade" id="pinModal" tabindex="-1" aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content">

                                <div class="modal-header bg-primary text-white">

                                    <h5 class="modal-title">
                                        Confirm Deposit
                                    </h5>

                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                                    </button>

                                </div>

                                <div class="modal-body">

                                    <div class="mb-3">

                                        <label class="form-label">
                                            Enter 4-Digit Transaction PIN
                                        </label>

                                        <input type="password" name="pin" class="form-control" maxlength="4" minlength="4"
                                            placeholder="****" required>

                                    </div>

                                </div>

                                <div class="modal-footer">

                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">

                                        Cancel

                                    </button>

                                    <button type="submit" class="btn btn-success">

                                        Confirm Deposit

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection