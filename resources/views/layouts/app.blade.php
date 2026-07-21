<!DOCTYPE html>
<html>

<head>

    <title>Bank Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

<body>

    <div class="container-fluid">

        <div class="row">

            @if(session('role') == 'manager')

                <div class="col-md-2 p-0">
                    @include('layouts.sidebar')
                </div>

                <div class="col-md-10 p-4">
                    @yield('content')
                </div>

            @elseif(session('role') == 'customer')

                <div class="col-md-2 p-0">
                    @include('layouts.customer_sidebar')
                </div>

                <div class="col-md-10 p-4">
                    @yield('content')
                </div>
            @else
                <div class="col-md-12 p-4">
                    @yield('content')
                </div>
            @endif

        </div>

    </div>

</body>

</html>