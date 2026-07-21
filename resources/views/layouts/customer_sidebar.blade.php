<div class="bg-dark text-white vh-100 p-3" style="width:250px;">

    <h4 class="text-center mb-4">
        🏦 Bank System
    </h4>

    <hr class="bg-light">

    <ul class="nav flex-column">

        <li class="nav-item mb-2">
            <a href="{{ route('customer.dashboard') }}" class="nav-link text-white">
                🏠 Dashboard
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('customer.deposit.index') }}" class="nav-link text-white">
                💰 Deposit
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('customer.withdraw.index') }}" class="nav-link text-white">
                💸 Withdraw
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('customer.transactions') }}" class="nav-link text-white">
                📜 Transactions
            </a>
        </li>

        <li class="nav-item mb-2">
            <a href="{{ route('customer.pin.index') }}" class="nav-link text-white">
                🔐 Change PIN
            </a>
        </li>

        <li class="nav-item mt-3">
            <a href="{{ route('logout') }}" class="btn btn-danger w-100">
                Logout
            </a>
        </li>

    </ul>


</div>