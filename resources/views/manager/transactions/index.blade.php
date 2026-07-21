@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h4>Transaction History</h4>

            </div>

            <form method="GET" action="{{ route('manager.transactions.index') }}" class="row mb-3" >

                <div class="col-md-3">

                    <label class="form-label">Select Employee</label>

                    <select name="employee_id" class="form-select" onchange="this.form.submit()">

                        <option value="">All Employees</option>
                        @foreach($employees as $employee)

                            <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>

                                {{ $employee->name }} ({{ $employee->account_number }})

                            </option>

                        @endforeach

                    </select>

                </div>

            </form>

            <div class="card-body">

                <table class="table table-bordered table-hover">

                    <thead class="table-primary">

                        <tr>

                            <th>Reference No</th>

                            <th>Name</th>

                            <th>Account No</th>

                            <th>Type</th>

                            <th>Amount</th>

                            <th>Balance</th>

                            <th>Date</th>

                            <th>Receipt</th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($transactions as $tran)

                            <tr>


                                <td>{{ $tran->reference_number }}</td>

                                <td>{{ $tran->user->name }}</td>

                                <td>{{ $tran->user->account_number }}</td>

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

                                    ₹ {{ number_format($tran->balance_after, 2) }}

                                </td>

                                <td>

                                    {{ date('d-m-Y H:i', strtotime($tran->transaction_date)) }}

                                </td>

                                <td>

                                    <a href="{{ route('manager.receipt.download', $tran->id) }}" class="btn btn-primary btn-sm">

                                        Download PDF

                                    </a>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

                {{ $transactions->links('pagination::simple-bootstrap-5') }}

            </div>

        </div>

    </div>

@endsection