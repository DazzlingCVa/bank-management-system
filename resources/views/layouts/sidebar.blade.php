<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="bg-dark text-white vh-100 p-3" style="width:250px;">

        <h4 class="text-center mb-4">
            🏦 Bank System
        </h4>

        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a href="{{ route('manager.dashboard') }}" class="nav-link text-white">
                    📊 Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('manager.users.create') }}" class="nav-link text-white">
                    ➕ Add Customer
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="{{ route('manager.users.index') }}" class="nav-link text-white">
                    👥 Customer List
                </a>
            </li>
            @if(session('user_id'))
                <li class="nav-item mb-2">
                    <a href="{{ route('manager.deposit.index', session('user_id')) }}" class="nav-link text-white">
                        💰 Deposit
                    </a>
                </li>

                <li class="nav-item mb-2">
                    <a href="{{ route('manager.withdraw.index', session('user_id')) }}" class="nav-link text-white">
                        💸 Withdraw
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('manager.transactions') }}" class="nav-link text-white">
                        📜 Transaction History
                    </a>
                </li>


                <li class="nav-item mb-2">
                    <a href="{{ route('manager.pin.index', session('user_id')) }}" class="nav-link text-white">
                        🔐 Change PIN
                    </a>

                </li>
            @endif

            <li class="nav-item mt-4">
                <a href="{{ route('logout') }}" class="btn btn-danger w-100">
                    Logout
                </a>
            </li>

        </ul>

    </div>
</body>

</html>