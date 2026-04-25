<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Snap;

class CheckoutController extends Controller
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function process(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart || count($cart) == 0) {
            return redirect()->route('home')->with('error', 'Keranjang kosong!');
        }

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:1000',
        ]);

        $totalPrice = 0;
        $itemDetails = [];
        
        foreach($cart as $id => $item) {
            $totalPrice += $item['price'] * $item['quantity'];
            $itemDetails[] = [
                'id' => $id,
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'name' => substr($item['name'], 0, 50)
            ];
        }

        $orderId = 'TRX-' . time() . '-' . Str::random(5);

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        foreach($cart as $id => $item) {
            $transaction->items()->create([
                'product_id' => $id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        $params = array(
            'transaction_details' => array(
                'order_id' => $orderId,
                'gross_amount' => $totalPrice,
            ),
            'customer_details' => array(
                'first_name' => $request->customer_name,
                'email' => $request->customer_email,
                'phone' => $request->customer_phone,
            ),
            'item_details' => $itemDetails
        );

        try {
            $snapToken = Snap::getSnapToken($params);
            $transaction->update(['snap_token' => $snapToken]);
            
            session()->forget('cart');
            return view('checkout.pay', compact('transaction', 'snapToken'));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function callback(Request $request)
    {
        $serverKey = config('services.midtrans.server_key');
        $hashed = hash("sha512", $request->order_id.$request->status_code.$request->gross_amount.$serverKey);
        
        if($hashed == $request->signature_key){
            $transaction = Transaction::where('order_id', $request->order_id)->first();
            if($transaction) {
                if($request->transaction_status == 'capture' || $request->transaction_status == 'settlement'){
                    $transaction->update(['status' => 'success']);
                } else if($request->transaction_status == 'expire' || $request->transaction_status == 'cancel' || $request->transaction_status == 'deny'){
                    $transaction->update(['status' => 'failed']);
                } else if($request->transaction_status == 'pending'){
                    $transaction->update(['status' => 'pending']);
                }
            }
        }
        return response()->json(['message' => 'Callback handled']);
    }
}
