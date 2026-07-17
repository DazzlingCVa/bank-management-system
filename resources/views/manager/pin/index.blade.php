@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-header bg-warning text-dark">
            <h4>Change PIN</h4>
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

            <form action="{{ route('manager.pin.update', $user->id) }}" method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Customer Name</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->name }}"
                               readonly>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Account Number</label>
                        <input type="text"
                               class="form-control"
                               value="{{ $user->account_number }}"
                               readonly>
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Current PIN</label>
                        <input type="password"
                               name="current_pin"
                               class="form-control"
                               maxlength="4"
                               placeholder="Enter Current PIN">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">New PIN</label>
                        <input type="password"
                               name="new_pin"
                               class="form-control"
                               maxlength="4"
                               placeholder="Enter New PIN">
                    </div>

                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Confirm PIN</label>
                        <input type="password"
                               name="confirm_pin"
                               class="form-control"
                               maxlength="4"
                               placeholder="Confirm New PIN">
                    </div>

                </div>

                <div class="mt-3">

                    <button type="submit" class="btn btn-primary">
                        Update PIN
                    </button>

                    <a href="{{ route('manager.users.index') }}"
                       class="btn btn-secondary">
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection