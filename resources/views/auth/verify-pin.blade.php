@extends('layouts.app')

@section('content')

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    <h3 class="text-center">

                        Verify PIN

                    </h3>

                </div>

                <div class="card-body">

                    <form action="{{ route('pin.check') }}" method="POST">

                        @csrf

                        <input type="hidden" name="id" value="{{ $user->id }}">

                        <div class="mb-3">

                            <label>

                                Enter PIN

                            </label>

                            <input type="password" maxlength="4" name="pin" class="form-control">

                        </div>

                        <div class="d-grid">

                            <button class="btn btn-warning">

                                Login

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

@endsection