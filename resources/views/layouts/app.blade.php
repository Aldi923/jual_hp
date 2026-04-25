<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Aldi PHONE STORE')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" />
    @stack('scripts')
</head>
<body class="bg-gray-50 flex flex-col min-h-screen">

    <nav class="bg-blue-700 text-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-2xl font-extrabold tracking-tight">📱 Aldi PHONE STORE</a>
            
            <div class="hidden md:flex space-x-6 items-center font-medium">
                <a href="{{ route('home') }}" class="hover:text-blue-200 transition">Beranda</a>
                <a href="{{ route('catalog') }}" class="hover:text-blue-200 transition">Katalog HP</a>
            </div>

            <div class="flex items-center space-x-4 relative">
                <a href="{{ route('wishlist.index') }}" class="hover:text-red-300 transition relative" title="Wishlist">
                    <i class="fas fa-heart text-xl"></i>
                    @if(session('wishlist') && count(session('wishlist')) > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-xs rounded-full px-1.5">{{ count(session('wishlist')) }}</span>
                    @endif
                </a>
                <a href="{{ route('cart.index') }}" class="hover:text-yellow-300 transition relative ml-4" title="Keranjang">
                    <i class="fas fa-shopping-cart text-xl"></i>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="absolute -top-2 -right-2 bg-yellow-400 text-blue-900 text-xs font-bold rounded-full px-1.5">{{ count(session('cart')) }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>


    <main class="flex-grow">
        @yield('content')
    </main>


    <footer class="bg-gray-900 text-gray-400 py-8 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2026 Aldi PHONE STORE. Solusi Gadget Terbaik Anda.</p>
        </div>
    </footer>
</body>
</html>
