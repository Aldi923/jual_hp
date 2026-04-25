@extends('layouts.app')
@section('title', $product->name . ' - Toko HP')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-100">
        <div class="flex flex-col md:flex-row">

            <div class="md:w-1/2 p-8 flex justify-center items-center bg-gray-50 relative">
                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="absolute top-4 right-4 z-10">
                    @csrf
                    <button type="submit" class="bg-white p-3 rounded-full shadow hover:bg-gray-100 transition" title="Tambah ke Wishlist">
                        <i class="fa-heart text-2xl {{ isset(session('wishlist', [])[$product->id]) ? 'fas text-red-500' : 'far text-gray-400' }}"></i>
                    </button>
                </form>
                <img src="{{ $product->image }}" alt="{{ $product->name }}" class="max-w-full h-auto object-contain rounded max-h-96 hover:scale-105 transition duration-300">
            </div>


            <div class="md:w-1/2 p-8">
                <div class="text-sm text-blue-600 font-bold mb-2 tracking-wider uppercase">{{ $product->brand }}</div>
                <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $product->name }}</h1>
                
                <div class="flex items-center mb-6">
                    <div class="flex items-center text-yellow-400 text-lg mr-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="{{ $i <= round($product->rating) ? 'fas' : 'far' }} fa-star"></i>
                        @endfor
                    </div>
                    <span class="text-gray-500 text-sm">({{ $product->rating }}/5 Rating)</span>
                    <span class="mx-3 text-gray-300">|</span>
                    <span class="text-gray-500 text-sm">Stok: {{ $product->stock }} unit</span>
                </div>

                <div class="text-4xl font-extrabold text-blue-700 mb-6">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </div>


                <div class="bg-blue-50 rounded-lg p-4 mb-6 border border-blue-100">
                    <h3 class="font-bold text-blue-900 mb-3 border-b border-blue-200 pb-2">Spesifikasi Singkat</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs text-gray-500">Kapasitas RAM</span>
                            <span class="font-semibold text-gray-800"><i class="fas fa-memory text-blue-500 mr-1"></i> {{ $product->ram ?? 'N/A' }} GB</span>
                        </div>
                        <div>
                            <span class="block text-xs text-gray-500">Penyimpanan Internal</span>
                            <span class="font-semibold text-gray-800"><i class="fas fa-hdd text-blue-500 mr-1"></i> {{ $product->storage ?? 'N/A' }} GB</span>
                        </div>
                        <div class="col-span-2">
                            <span class="block text-xs text-gray-500">Resolusi Kamera</span>
                            <span class="font-semibold text-gray-800"><i class="fas fa-camera text-blue-500 mr-1"></i> {{ $product->camera ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>

                <p class="text-gray-600 mb-8 leading-relaxed">{{ $product->description }}</p>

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

                @if($product->stock > 0)
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex gap-4">
                    @csrf
                    <div class="w-1/3">
                        <label class="block text-sm text-gray-500 mb-1">Jumlah</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" required class="w-full border border-gray-300 p-3 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none text-center font-bold">
                    </div>
                    <div class="w-2/3 flex items-end">
                        <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-bold hover:bg-blue-700 transition shadow-lg flex justify-center items-center">
                            <i class="fas fa-cart-plus mr-2"></i> Masukkan Keranjang
                        </button>
                    </div>
                </form>
                @else
                <div class="bg-red-50 border border-red-100 text-red-600 text-center py-4 rounded-lg font-bold flex items-center justify-center shadow-inner">
                    <i class="fas fa-box-open mr-2"></i> Mohon Maaf, Stok Sedang Habis
                </div>
                @endif
            </div>
        </div>


        <div class="border-t border-gray-200">
            <div class="p-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6 border-l-4 border-blue-600 pl-3">Ulasan Pembeli</h3>
                @php
                    $reviews = json_decode($product->reviews, true);
                @endphp
                
                @if($reviews && count($reviews) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($reviews as $review)
                            <div class="bg-gray-50 rounded-lg p-5 border border-gray-100">
                                <div class="flex justify-between items-start mb-3">
                                    <div>
                                        <div class="font-bold text-gray-800">{{ $review['reviewerName'] ?? 'Anonim' }}</div>
                                        <div class="text-xs text-gray-400">{{ isset($review['date']) ? date('d M Y', strtotime($review['date'])) : '' }}</div>
                                    </div>
                                    <div class="text-yellow-400 text-sm">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="{{ $i <= ($review['rating'] ?? 0) ? 'fas' : 'far' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-gray-600 italic">"{{ $review['comment'] ?? '' }}"</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500 bg-gray-50 rounded-lg">
                        <i class="far fa-comment-dots text-4xl mb-3 text-gray-300"></i>
                        <p>Belum ada ulasan untuk produk ini.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
