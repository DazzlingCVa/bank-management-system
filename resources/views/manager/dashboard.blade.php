@extends('layouts.app')

@section('content')

    <div class="container-fluid">
        <h3 class="mb-4">
            Manager Dashboard
        </h3>

        {{-- Manager Details --}}
        <div class="row mb-4">

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Manager Name</h6>
                        <h5>{{ $manager->name }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Account Number</h6>
                        <h5>{{ $manager->account_number }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Bank</h6>
                        <h5>{{ optional($manager->bank)->bank_name ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow border-0">
                    <div class="card-body">
                        <h6 class="text-muted">Branch</h6>
                        <h5>{{ optional($manager->branch)->branch_name ?? 'N/A' }}</h5>
                    </div>
                </div>
            </div>

        </div>

        {{-- Dashboard Cards --}}
        <div class="row mb-4">

            <div class="col-md-3">

                <div class="card text-white bg-success shadow">

                    <div class="card-body text-center">

                        <h5>Available Balance</h5>

                        <h2>
                            ₹ {{ number_format($totalBalance, 2) }}
                        </h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card text-white bg-primary shadow">

                    <div class="card-body text-center">

                        <h5>Total Deposits</h5>

                        <h2>{{ $totalDeposit }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card text-white bg-danger shadow">

                    <div class="card-body text-center">

                        <h5>Total Withdrawals</h5>

                        <h2>{{ $totalWithdraw }}</h2>

                    </div>

                </div>

            </div>

            <div class="col-md-3">

                <div class="card text-white bg-warning shadow">

                    <div class="card-body text-center">

                        <h5>Total Customer</h5>

                        <h2>{{ $totalCustomers }}</h2>

                    </div>

                </div>

            </div>

        </div>
        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-striped text-center align-middle">

                    <thead class="table-primary">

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
    </div>

@endsection