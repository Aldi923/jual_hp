@extends('layouts.app')
@section('title', 'Wishlist - Aldi PHONE STORE')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="flex items-center mb-8">
        <i class="fas fa-heart text-red-500 text-3xl mr-4"></i>
        <h2 class="text-3xl font-bold text-gray-800">Wishlist Saya</h2>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 flex items-center shadow-sm">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(count($wishlist) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($wishlist as $id => $item)
                <div class="bg-white rounded-lg shadow hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full relative">
                    <form action="{{ route('wishlist.toggle', $id) }}" method="POST" class="absolute top-2 right-2 z-10">
                        @csrf
                        <button type="submit" class="bg-white p-2 rounded-full shadow hover:bg-gray-50 transition" title="Hapus dari Wishlist">
                            <i class="fas fa-trash-alt text-red-500"></i>
                        </button>
                    </form>
                
                    <a href="{{ route('product.show', $id) }}" class="block p-4 flex-grow">
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-40 object-contain mb-4">
                        <h3 class="font-bold text-gray-800 leading-tight mb-2 line-clamp-2">{{ $item['name'] }}</h3>
                        <div class="text-lg font-bold text-blue-600">Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                    </a>
                    
                    <div class="p-4 border-t border-gray-100">
                        <form action="{{ route('cart.add', $id) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded font-bold hover:bg-blue-700 transition flex justify-center items-center text-sm">
                                <i class="fas fa-cart-plus mr-2"></i> Ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-16 text-center">
            <i class="far fa-heart text-6xl text-gray-200 mb-4"></i>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Wishlist Anda Kosong</h3>
            <p class="text-gray-500 max-w-md mx-auto mb-8">Anda belum menyimpan produk apapun. Temukan HP favoritmu sekarang!</p>
            <a href="{{ route('catalog') }}" class="inline-block px-8 py-3 bg-blue-600 text-white font-bold rounded-lg hover:bg-blue-700 transition shadow">Mulai Belanja</a>
        </div>
    @endif
</div>
@endsection
