@extends('layouts.app')

@section('content')

    <div class="container mt-4">

        <div class="row mb-3">

            <div class="col-md-6">

                <h2>Customer List</h2>

            </div>

            <div class="col-md-6">

                <form action="{{ route('manager.users.index') }}" method="GET">

                    <div class="input-group">

                        <input type="text" name="search" class="form-control"
                            placeholder="Search by Employee ID, Name, Username..." value="{{ request('search') }}">

                        <button class="btn btn-primary" type="submit">

                            Search

                        </button>

                        <a href="{{ route('manager.users.index') }}" class="btn btn-secondary">

                            Reset

                        </a>

                        <a href="{{ route('manager.users.create') }}" class="btn btn-success">

                            + Add Customer

                        </a>

                    </div>

                </form>

            </div>
        </div>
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

                        <th>Actions</th>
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

                            <td>

                                <a href="{{ route('manager.users.edit', $emp->id) }}" class="btn btn-warning btn-sm">

                                    Edit

                                </a>

                                <form action="{{ route('manager.users.destroy', $emp->id) }}" method="POST" class="d-inline">

                                    @csrf

                                    @method('DELETE')

                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this customer?')">

                                        Delete

                                    </button>

                                </form>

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