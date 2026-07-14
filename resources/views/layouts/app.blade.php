<!DOCTYPE html>
<html>

<head>

    <title>Bank Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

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

            @else

                <div class="col-md-12 p-4">
                    @yield('content')
                </div>

            @endif

        </div>

    </div>

</body>

</html>