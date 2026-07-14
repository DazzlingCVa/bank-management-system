@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header text-center bg-primary text-white">

                    <h3>Bank Login</h3>

                </div>

                <div class="card-body">

                    <form action="{{ route('login.check') }}" method="POST">

                        @csrf

                        <div class="mb-3">

                            <label class="form-label">

                                Username

                            </label>

                            <input type="text" name="username" class="form-control" placeholder="Enter Username">

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-primary">

                                Continue

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection