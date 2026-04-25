@extends('layouts.app')
@section('title', 'Invoice - ' . $transaction->order_id)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">

        <div class="bg-blue-600 text-white p-8 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="mb-4 md:mb-0">
                <h1 class="text-3xl font-extrabold mb-1 tracking-wider">INVOICE</h1>
                <p class="text-blue-100 font-mono">#{{ $transaction->order_id }}</p>
                <p class="text-sm text-blue-200 mt-2"><i class="far fa-calendar-alt mr-1"></i> {{ $transaction->created_at->format('d M Y, H:i') }}</p>
            </div>
            <div class="text-left md:text-right">
                <p class="font-medium text-blue-100 mb-2">Status Pembayaran</p>
                @if($transaction->status == 'success' || $transaction->status == 'settlement')
                    <span class="bg-green-500 text-white px-5 py-2 rounded-full text-sm font-bold shadow inline-block"><i class="fas fa-check-circle mr-1"></i> LUNAS</span>
                @elseif($transaction->status == 'pending')
                    <span class="bg-yellow-400 text-blue-900 px-5 py-2 rounded-full text-sm font-bold shadow inline-block"><i class="fas fa-clock mr-1"></i> MENUNGGU PEMBAYARAN</span>
                @else
                    <span class="bg-red-500 text-white px-5 py-2 rounded-full text-sm font-bold shadow inline-block"><i class="fas fa-times-circle mr-1"></i> DIBATALKAN</span>
                @endif
            </div>
        </div>

        <div class="p-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8 border-b border-gray-100 pb-8">
                <div>
                    <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-3">Ditagih Kepada:</h3>
                    <p class="font-bold text-gray-800 text-lg">{{ $transaction->customer_name }}</p>
                    <p class="text-gray-600 mt-1"><i class="fas fa-envelope text-gray-400 mr-2"></i> {{ $transaction->customer_email }}</p>
                    <p class="text-gray-600 mt-1"><i class="fas fa-phone text-gray-400 mr-2"></i> {{ $transaction->customer_phone }}</p>
                </div>
                <div>
                    <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-3">Alamat Pengiriman:</h3>
                    <p class="text-gray-700 leading-relaxed bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i> {{ $transaction->customer_address ?? 'Alamat tidak tersedia' }}
                    </p>
                </div>
            </div>


            <div class="mb-8">
                <h3 class="text-gray-500 text-xs font-bold uppercase tracking-wider mb-4">Detail Pesanan</h3>
                <div class="hidden md:grid grid-cols-12 gap-4 py-3 bg-gray-50 rounded-t-lg px-4 font-bold text-gray-600 text-sm border border-gray-200 border-b-0">
                    <div class="col-span-6">Produk</div>
                    <div class="col-span-2 text-center">Harga</div>
                    <div class="col-span-1 text-center">Qty</div>
                    <div class="col-span-3 text-right">Subtotal</div>
                </div>

                <div class="border border-gray-200 rounded-b-lg md:rounded-t-none px-4 bg-white">
                    @foreach($transaction->items as $item)
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4 py-4 border-b border-gray-100 items-center last:border-0">
                        <div class="col-span-1 md:col-span-6 flex items-center">
                            <img src="{{ $item->product->image }}" class="w-12 h-12 object-contain bg-gray-50 border rounded p-1 mr-4">
                            <span class="font-semibold text-gray-800">{{ $item->product->name }}</span>
                        </div>
                        <div class="col-span-1 md:col-span-2 text-center text-gray-600 text-sm">
                            Rp {{ number_format($item->price, 0, ',', '.') }}
                        </div>
                        <div class="col-span-1 text-center text-gray-600 bg-gray-50 rounded py-1">
                            x{{ $item->quantity }}
                        </div>
                        <div class="col-span-1 md:col-span-3 text-right font-bold text-gray-800">
                            Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>


            <div class="flex justify-end mb-8">
                <div class="w-full md:w-1/2 bg-blue-50 p-6 rounded-xl border border-blue-100">
                    <div class="flex justify-between items-center mb-3">
                        <span class="text-gray-600">Subtotal Produk</span>
                        <span class="font-semibold text-gray-800">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between items-center mb-4 pb-4 border-b border-blue-200">
                        <span class="text-gray-600">Biaya Pengiriman</span>
                        <span class="font-semibold text-green-600">Gratis</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-blue-900">Total Pembayaran</span>
                        <span class="text-2xl font-black text-blue-700">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>


            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 border-t border-gray-100 pt-8 mt-4">
                @if($transaction->status == 'pending')
                    <a href="{{ route('checkout.process') }}" onclick="event.preventDefault(); document.getElementById('pay-again-form').submit();" class="bg-yellow-400 text-blue-900 px-6 py-2 rounded-lg font-bold shadow hover:bg-yellow-500 transition">
                        <i class="fas fa-credit-card mr-2"></i> Lanjutkan Pembayaran
                    </a>
                    <form id="pay-again-form" action="{{ route('checkout.process') }}" method="POST" class="hidden">
                        @csrf
                        <input type="hidden" name="customer_name" value="{{ $transaction->customer_name }}">
                        <input type="hidden" name="customer_email" value="{{ $transaction->customer_email }}">
                        <input type="hidden" name="customer_phone" value="{{ $transaction->customer_phone }}">
                        <input type="hidden" name="customer_address" value="{{ $transaction->customer_address }}">
                    </form>
                @endif
                <a href="{{ route('home') }}" class="text-blue-600 font-semibold hover:underline bg-blue-50 px-6 py-2 rounded-lg transition hover:bg-blue-100">
                    <i class="fas fa-home mr-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
