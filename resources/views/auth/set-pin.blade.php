@extends('layouts.app')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow">

            <div class="card-header bg-success text-white text-center">

                <h3>Set PIN</h3>

            </div>

            <div class="card-body">

                <form action="{{ route('pin.store') }}" method="POST">

                    @csrf

                    <input
                        type="hidden"
                        name="id"
                        value="{{ $user->id }}">

                    <div class="mb-3">

                        <label>

                            Enter PIN

                        </label>

                        <input
                            type="password"
                            maxlength="4"
                            name="pin"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label>

                            Confirm PIN

                        </label>

                        <input
                            type="password"
                            maxlength="4"
                            name="confirm_pin"
                            class="form-control">

                    </div>

                    <div class="d-grid">

                        <button class="btn btn-success">

                            Save PIN

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection