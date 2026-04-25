@extends('layouts.app')
@section('title', 'Keranjang Belanja - Toko HP')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold mb-8 text-gray-800 border-l-4 border-blue-600 pl-3">Keranjang Belanja</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
            <i class="fas fa-exclamation-circle mr-2"></i> {{ session('error') }}
        </div>
    @endif

    @if(count(session('cart', [])) > 0)
    <div class="flex flex-col lg:flex-row gap-8">

        <div class="lg:w-2/3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="hidden md:grid grid-cols-12 gap-4 p-4 bg-gray-50 border-b font-bold text-gray-600 text-sm">
                    <div class="col-span-6">Produk</div>
                    <div class="col-span-2 text-center">Harga</div>
                    <div class="col-span-2 text-center">Jumlah</div>
                    <div class="col-span-2 text-center">Subtotal</div>
                </div>

                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $item)
                @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 p-4 border-b items-center">
                    <div class="col-span-1 md:col-span-6 flex items-center gap-4">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-20 h-20 object-contain rounded bg-white p-1 border">
                        <div>
                            <h3 class="font-bold text-gray-800 line-clamp-2">{{ $item['name'] }}</h3>
                            <form action="{{ route('cart.remove', $id) }}" method="POST" class="mt-2">
                                @csrf
                                <button type="submit" class="text-sm text-red-500 hover:text-red-700 flex items-center"><i class="fas fa-trash-alt mr-1"></i> Hapus</button>
                            </form>
                        </div>
                    </div>
                    <div class="col-span-1 md:col-span-2 text-center font-semibold text-gray-700">
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </div>
                    <div class="col-span-1 md:col-span-2">
                        <form action="{{ route('cart.update', $id) }}" method="POST" class="flex justify-center items-center">
                            @csrf
                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" class="w-16 border rounded p-1 text-center mr-2 focus:ring focus:ring-blue-200 outline-none">
                            <button type="submit" class="text-blue-600 hover:text-blue-800" title="Update Jumlah"><i class="fas fa-sync-alt"></i></button>
                        </form>
                    </div>
                    <div class="col-span-1 md:col-span-2 text-center font-bold text-blue-600">
                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
                
                <div class="p-6 bg-gray-50 flex justify-between items-center">
                    <a href="{{ route('catalog') }}" class="text-blue-600 font-semibold hover:underline flex items-center"><i class="fas fa-arrow-left mr-2"></i> Lanjut Belanja</a>
                    <div class="text-right">
                        <div class="text-sm text-gray-500 mb-1">Total Keranjang</div>
                        <div class="text-2xl font-black text-gray-800">Rp {{ number_format($total, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>


        <div class="lg:w-1/3">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 sticky top-24">
                <h3 class="text-xl font-bold mb-6 border-b pb-3 text-gray-800"><i class="fas fa-map-marker-alt text-blue-600 mr-2"></i> Informasi Pengiriman</h3>
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="customer_name" required class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Email</label>
                        <input type="email" name="customer_email" required class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">No. HP / WhatsApp</label>
                        <input type="text" name="customer_phone" required class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap</label>
                        <textarea name="customer_address" required rows="3" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-600 text-white py-3.5 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg text-lg flex justify-center items-center">
                        <i class="fas fa-lock mr-2"></i> Proses Pembayaran
                    </button>
                    <p class="text-xs text-center text-gray-400 mt-4"><i class="fas fa-shield-alt"></i> Pembayaran aman didukung oleh Midtrans</p>
                </form>
            </div>
        </div>
    </div>
    @else
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-16 text-center">
        <i class="fas fa-shopping-basket text-6xl text-gray-200 mb-4"></i>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Belanja Kosong</h3>
        <p class="text-gray-500 max-w-md mx-auto mb-8">Anda belum menambahkan produk apapun ke dalam keranjang. Yuk temukan HP impianmu sekarang!</p>
        <a href="{{ route('catalog') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow">Mulai Belanja</a>
    </div>
    @endif
</div>
@endsection
