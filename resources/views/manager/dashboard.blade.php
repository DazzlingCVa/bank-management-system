@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <h2 class="mb-4">

            Manager Dashboard

        </h2>

        <div class="row">

            <div class="col-md-3">

                <div class="card border-primary shadow">

                    <div class="card-body text-center">

                        <h6>Total Customers</h6>

                        <h2>{{ $totalCustomers }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-success shadow">

                    <div class="card-body text-center">

                        <h6>Total Balance</h6>

                        <h2>₹ {{ number_format($totalBalance, 2) }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card border-success shadow">

                    <div class="card-body text-center">

                        <h6>Count Deposit</h6>

                        <h2> {{ $totalDeposit }}</h2>

                    </div>

                </div>

            </div>


            <div class="col-md-3">

                <div class="card border-success shadow">

                    <div class="card-body text-center">

                        <h6>Count Withdraw</h6>

                        <h2>{{ $totalWithdraw }}</h2>

                    </div>

                </div>

            </div>


        </div>
        <br>
        <br>

        <div class="table-responsive">

            <table class="table table-bordered table-hover table-striped text-center align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Employee ID</th>

                        <th>Name</th>

                        <th>Username</th>

                        <th>Email</th>

                        <th>Mobile</th>

                        <th>Balance</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($data as $emp)

                        <tr>

                            <td>{{ $emp->employee_id }}</td>

                            <td>{{ $emp->name }}</td>

                            <td>{{ $emp->username }}</td>

                            <td>{{ $emp->email }}</td>

                            <td>{{ $emp->mobile }}</td>

                            <td>
                                ₹ {{ number_format($emp->balance, 2) }}
                            </td>

                            <td>

                                @if($emp->status == 'Active')

                                    <span class="badge bg-success">

                                        Active

                                    </span>

                                @else

                                    <span class="badge bg-danger">

                                        Inactive

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="9">

                                No Customers Found

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

            <div class="d-flex justify-content-end mt-3">
                {{ $data->links('pagination::simple-bootstrap-5') }}
            </div>
        </div>

    </div>

@endsection