<!DOCTYPE html>
<html>

<head>

    <title>Bank Management System</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
    $(document).ready(function () {

        $('#bank_id').change(function () {

            let bankId = $(this).val();

            $('#branch_id').html('<option value="">Loading...</option>');

            $.ajax({
                url: '/get-branches/' + bankId,
                type: 'GET',
                success: function (data) {

                    let option = '<option value="">Select Branch</option>';

                    $.each(data, function (key, value) {

                        option += '<option value="' + value.id + '">'
                            + value.branch_name +
                            '</option>';

                    });

                    $('#branch_id').html(option);

                }
            });

        });

    });
</script>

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