@extends('layouts.app')
@section('title', 'Katalog HP - Aldi PHONE STORE')

@section('content')
<div class="bg-blue-600 text-white py-8 mb-8 shadow-inner">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold">Katalog Handphone</h1>
        <p class="text-blue-100 mt-2 text-lg">Cari dan temukan spesifikasi HP sesuai kebutuhanmu</p>
    </div>
</div>

<div class="container mx-auto px-4 pb-12">
    <div class="flex flex-col lg:flex-row gap-8">

        <div class="w-full lg:w-1/4">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24 border border-gray-100">
                <h3 class="text-lg font-bold mb-4 border-b pb-2"><i class="fas fa-filter mr-2 text-blue-600"></i> Filter Produk</h3>
                <form action="{{ route('catalog') }}" method="GET">

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Cari Nama</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Contoh: iPhone..." class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Pilih Brand</label>
                        <select name="brand" onchange="this.form.submit()" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Semua">Semua Brand</option>
                            @foreach($brands as $b)
                                <option value="{{ $b }}" {{ request('brand') == $b ? 'selected' : '' }}>{{ $b }}</option>
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-2">Kapasitas RAM</label>
                        <select name="ram" onchange="this.form.submit()" class="w-full border border-gray-300 p-2.5 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                            <option value="Semua">Semua Kapasitas</option>
                            @foreach($rams as $r)
                                @if($r)
                                <option value="{{ $r }}" {{ request('ram') == $r ? 'selected' : '' }}>{{ $r }} GB</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-3">
                        <button type="submit" class="w-full bg-blue-600 text-white py-2.5 rounded-lg font-bold hover:bg-blue-700 transition shadow">Terapkan Filter</button>
                        <a href="{{ route('catalog') }}" class="w-full bg-gray-100 text-gray-600 text-center py-2.5 rounded-lg font-bold hover:bg-gray-200 transition">Reset Filter</a>
                    </div>
                </form>
            </div>
        </div>


        <div class="w-full lg:w-3/4">
            @if($products->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($products as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
            
            <div class="mt-10 flex justify-center">
                {{ $products->appends(request()->query())->links() }}
            </div>
            @else
            <div class="bg-white rounded-xl shadow-sm p-16 text-center border border-gray-100">
                <i class="fas fa-search text-6xl text-gray-200 mb-4"></i>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">Produk Tidak Ditemukan</h3>
                <p class="text-gray-500 max-w-md mx-auto">Kami tidak dapat menemukan HP yang cocok dengan filter yang Anda pilih. Coba sesuaikan filter pencarian.</p>
                <a href="{{ route('catalog') }}" class="inline-block mt-6 px-6 py-2 bg-blue-50 text-blue-600 font-bold rounded-lg hover:bg-blue-100 transition">Lihat Semua HP</a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
