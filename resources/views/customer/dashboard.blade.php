@extends('layouts.app')

@section('content')

    <div class="container-fluid">

        <h3 class="mb-4">
            Customer Dashboard
        </h3>

        {{-- Customer Details --}}
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Customer Name</h6>
                        <h5>{{ $customer->name }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Account Number</h6>
                        <h5>{{ $customer->account_number }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Bank</h6>
                        <h5>{{ optional($customer->bank)->bank_name ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Branch</h6>
                        <h5>{{ optional($customer->branch)->branch_name ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>

        </div>

        {{-- Dashboard Cards --}}
        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card text-white bg-success shadow">

                    <div class="card-body text-center">

                        <h5>Available Balance</h5>

                        <h2>
                            ₹ {{ number_format($totalBalance, 2) }}
                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-white bg-primary shadow">

                    <div class="card-body text-center">

                        <h5>Total Deposits</h5>

                        <h2>{{ $totalDeposit }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card text-white bg-danger shadow">

                    <div class="card-body text-center">

                        <h5>Total Withdrawals</h5>

                        <h2>{{ $totalWithdraw }}</h2>

                    </div>

                </div>

            </div>

        </div>

        {{-- Transaction History --}}

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">
                    Recent Transaction History
                </h5>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover text-center align-middle">

                        <thead class="table-primary">

                            <tr>

                                <th>Reference No</th>

                                <th>Type</th>

                                <th>Amount</th>

                                <th>Balance Before</th>

                                <th>Balance After</th>

                                <th>Date</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($data as $tran)

                                <tr>

                                    ]
                                    <td>
                                        {{ $tran->reference_number }}
                                    </td>

                                    <td>

                                        @if($tran->transaction_type == 'Deposit')

                                            <span class="badge bg-success">
                                                Deposit
                                            </span>

                                        @else

                                            <span class="badge bg-danger">
                                                Withdraw
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        ₹ {{ number_format($tran->amount, 2) }}

                                    </td>

                                    <td>

                                        ₹ {{ number_format($tran->balance_before, 2) }}

                                    </td>

                                    <td>

                                        ₹ {{ number_format($tran->balance_after, 2) }}

                                    </td>

                                    <td>

                                        {{ date('d-m-Y h:i A', strtotime($tran->transaction_date)) }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="7">

                                        No Transactions Found

                                    </td>

                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

                <div class="d-flex justify-content-end mt-3">

                    {{ $data->links('pagination::simple-bootstrap-5') }}

                </div>

            </div>

        </div>

    </div>

@endsection