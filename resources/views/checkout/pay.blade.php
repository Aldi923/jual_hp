@extends('layouts.app')
@section('title', 'Pembayaran - Toko HP')

@section('content')
<div class="container mx-auto mt-12 px-4 pb-12 flex justify-center">
    <div class="bg-white rounded-xl shadow-lg p-8 max-w-md w-full border border-gray-100 text-center">
        <i class="fas fa-money-check-alt text-5xl text-blue-600 mb-4"></i>
        <h2 class="text-3xl font-bold mb-2 text-gray-800">Selesaikan Pembayaran</h2>
        <p class="text-gray-500 mb-6">Order ID: <span class="font-bold text-gray-700">{{ $transaction->order_id }}</span></p>
        
        <div class="bg-blue-50 p-5 rounded-lg mb-8 text-left shadow-inner border border-blue-100">
            <h3 class="font-bold border-b border-blue-200 pb-2 mb-3 text-blue-900">Ringkasan Pesanan:</h3>
            <ul class="mb-4 text-sm text-gray-700 space-y-2">
                @foreach($transaction->items as $item)
                    <li class="flex justify-between items-start">
                        <span class="pr-4">{{ $item->product->name }} <strong class="text-blue-600">(x{{ $item->quantity }})</strong></span>
                        <span class="whitespace-nowrap font-medium">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="flex justify-between items-center border-t border-blue-200 pt-3 mt-3">
                <span class="text-gray-600">Total Tagihan</span>
                <span class="text-xl font-black text-blue-700">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <button id="pay-button" class="w-full bg-blue-600 text-white py-3.5 rounded-lg font-bold hover:bg-blue-700 transition text-lg shadow-lg flex justify-center items-center">
            <i class="fas fa-credit-card mr-2"></i> Bayar Sekarang
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.clientKey') }}"></script>
<script type="text/javascript">
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('pay-button').onclick = function(){
            snap.pay('{{ $snapToken }}', {
                onSuccess: function(result){
                    window.location.href = '/invoice/{{ $transaction->order_id }}';
                },
                onPending: function(result){
                    window.location.href = '/invoice/{{ $transaction->order_id }}';
                },
                onError: function(result){
                    window.location.href = '/invoice/{{ $transaction->order_id }}';
                },
                onClose: function(){
                    window.location.href = '/invoice/{{ $transaction->order_id }}';
                }
            });
        };
    });
</script>
@endpush
