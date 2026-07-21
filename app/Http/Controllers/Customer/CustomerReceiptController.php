<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerReceiptController extends Controller
{
    public function download($id)
    {
        $transaction = Transaction::with(['user.bank', 'user.branch'])
            ->findOrFail($id);


        $pdf = Pdf::loadView(
            'customer.receipt.receipt',
            compact('transaction')
        );

        return $pdf->download(
            'Receipt_' . $transaction->reference_number . '.pdf'
        );
    }
}