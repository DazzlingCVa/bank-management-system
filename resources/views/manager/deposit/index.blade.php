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

            @if($errors->any())

                <div class="alert alert-danger">

                    <ul>

                        @foreach($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif

            <form action="{{ route('manager.deposit.store',$user->id) }}"
                  method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Account Number</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $user->account_number }}"
                               readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Customer Name</label>

                        <input type="text"
                               class="form-control"
                               value="{{ $user->name }}"
                               readonly>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Current Balance</label>

                        <input type="text"
                               class="form-control"
                               value="₹ {{ number_format($user->balance,2) }}"
                               readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label>Deposit Amount</label>

                        <input type="number"
                               name="amount"
                               class="form-control"
                               placeholder="Enter Deposit Amount">

                    </div>

                </div>

                <button class="btn btn-success">

                    Deposit

                </button>

                <a href="{{ route('manager.users.index') }}"
                   class="btn btn-secondary">

                    Back

                </a>

            </form>

        </div>

    </div>

</div>

@endsection