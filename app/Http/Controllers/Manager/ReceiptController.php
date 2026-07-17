<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class ReceiptController extends Controller
{
    public function download($id)
    {
        $transaction = Transaction::with(['user.bank', 'user.branch'])
                        ->findOrFail($id);

                
        $pdf = Pdf::loadView(
            'manager.receipt.receipt',
            compact('transaction')
        );

        return $pdf->download(
            'Receipt_'.$transaction->reference_number.'.pdf'
        );
    }
}