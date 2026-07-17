<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Transaction Receipt</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 30px;
            font-size: 14px;
        }

        h2,
        h4 {
            text-align: center;
            margin: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        table td {
            border: 1px solid #000;
            padding: 10px;
        }

        .label {
            font-weight: bold;
            width: 40%;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            font-weight: bold;
        }
    </style>

</head>

<body>

    <h2>{{ $transaction->user->bank->bank_name }}</h2>
    <h4>{{ $transaction->user->branch->branch_name }}</h4>
    <h4>Transaction Receipt</h4>

    <table>

        <tr>
            <td class="label">Reference Number</td>
            <td>{{ $transaction->reference_number }}</td>
        </tr>

        <tr>
            <td class="label">Customer Name</td>
            <td>{{ $transaction->user->name }}</td>
        </tr>

        <tr>
            <td class="label">Account Number</td>
            <td>{{ $transaction->user->account_number }}</td>
        </tr>

        <tr>
            <td class="label">Transaction Type</td>
            <td>{{ $transaction->transaction_type }}</td>
        </tr>

        <tr>
            <td class="label">Amount</td>
            <td>₹ {{ number_format($transaction->amount, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Balance Before</td>
            <td>₹ {{ number_format($transaction->balance_before, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Balance After</td>
            <td>₹ {{ number_format($transaction->balance_after, 2) }}</td>
        </tr>

        <tr>
            <td class="label">Transaction Date</td>
            <td>{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y h:i A') }}</td>
        </tr>

    </table>

    <div class="footer">
        Thank You for Banking with {{ $transaction->user->bank->bank_name  }}
    </div>

</body>

</html>