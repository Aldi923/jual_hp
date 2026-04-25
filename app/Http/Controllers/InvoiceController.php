<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Transaction as MidtransTransaction;

class InvoiceController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function show($orderId)
    {
        $transaction = Transaction::with('items.product')->where('order_id', $orderId)->firstOrFail();
        
        // Cek status langsung ke server Midtrans (solusi untuk localhost yang tidak bisa menerima callback webhook)
        if ($transaction->status == 'pending') {
            try {
                $status = MidtransTransaction::status($orderId);
                if ($status->transaction_status == 'capture' || $status->transaction_status == 'settlement') {
                    $transaction->update(['status' => 'success']);
                } else if ($status->transaction_status == 'expire' || $status->transaction_status == 'cancel' || $status->transaction_status == 'deny') {
                    $transaction->update(['status' => 'failed']);
                }
            } catch (\Exception $e) {
                // Abaikan jika transaksi belum tercatat di sistem Midtrans
            }
        }

        return view('invoice.show', compact('transaction'));
    }
}
