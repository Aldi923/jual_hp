<div class="bg-white rounded-lg shadow hover:shadow-xl transition duration-300 border border-gray-100 flex flex-col h-full relative">

    <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST" class="absolute top-2 right-2 z-10">
        @csrf
        <button type="submit" class="bg-white p-2 rounded-full shadow hover:bg-gray-50 transition">
            <i class="fa-heart {{ isset(session('wishlist', [])[$product->id]) ? 'fas text-red-500' : 'far text-gray-400' }}"></i>
        </button>
    </form>

    <a href="{{ route('product.show', $product->id) }}" class="block p-4 flex-grow">
        <img src="{{ $product->image }}" alt="{{ $product->name }}" class="w-full h-40 object-contain mb-4">
        <div class="text-sm text-gray-500 mb-1">{{ $product->brand }}</div>
        <h3 class="font-bold text-gray-800 leading-tight mb-2 line-clamp-2">{{ $product->name }}</h3>
        <div class="flex items-center text-yellow-500 text-xs mb-2">
            <i class="fas fa-star mr-1"></i> {{ $product->rating }}
        </div>
        <div class="text-lg font-bold text-blue-600">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
    </a>
</div>
