@extends('layouts.app')

@section('title', 'Beranda - Aldi PHONE STORE')

@section('content')

<div class="bg-gradient-to-r from-blue-600 to-indigo-800 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Promo Gadget Terbesar!</h1>
        <p class="text-xl mb-8 text-blue-100">Dapatkan HP impianmu dengan harga mahasiswa. Diskon hingga 30%!</p>
        <a href="{{ route('catalog') }}" class="bg-yellow-400 text-blue-900 px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-lg text-lg">Belanja Sekarang</a>
    </div>
</div>


<div class="container mx-auto px-4 py-12">
    <h2 class="text-2xl font-bold text-center mb-8 text-gray-800">Brand Populer</h2>
    <div class="flex flex-wrap justify-center gap-4">
        @foreach(['Apple', 'Samsung', 'Vivo', 'Oppo', 'Xiaomi'] as $b)
            <a href="{{ route('catalog', ['brand' => $b]) }}" class="bg-white px-6 py-3 rounded-lg shadow font-semibold text-gray-700 hover:bg-blue-50 transition border border-gray-100">
                {{ $b }}
            </a>
        @endforeach
    </div>
</div>


<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-end mb-6">
        <h2 class="text-3xl font-bold text-gray-800 border-l-4 border-blue-600 pl-3">Produk Terlaris 🔥</h2>
        <a href="{{ route('catalog') }}" class="text-blue-600 hover:underline">Lihat Semua</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($terlaris as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</div>


<div class="container mx-auto px-4 py-8 bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">
    <div class="flex justify-between items-end mb-6">
        <h2 class="text-3xl font-bold text-gray-800 border-l-4 border-green-500 pl-3">Baru Rilis ✨</h2>
        <a href="{{ route('catalog') }}" class="text-blue-600 hover:underline">Katalog Lengkap</a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($terbaru as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</div>
@endsection
