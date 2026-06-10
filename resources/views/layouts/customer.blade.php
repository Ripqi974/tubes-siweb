<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafeMeet</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="bg-[#f5fbf7] text-gray-700">

<!-- BACKGROUND DECOR -->
<div class="fixed -top-32 -left-32 w-[500px] h-[500px] bg-green-200/30 rounded-full blur-3xl -z-10"></div>
<div class="fixed bottom-0 right-0 w-[600px] h-[600px] bg-green-100/40 rounded-full blur-3xl -z-10"></div>

<!-- NAVBAR -->
<nav class="fixed top-0 left-0 w-full z-50 bg-white/70 backdrop-blur-xl border-b border-green-100 shadow-sm">

    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <!-- LOGO -->
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-green-600 rounded-xl flex items-center justify-center text-white font-bold shadow-md">
                C
            </div>
            <div class="text-2xl font-extrabold text-green-700 tracking-wide">
                CafeMeet
            </div>
        </div>

        <!-- MENU -->
        <ul class="hidden md:flex items-center gap-8 text-gray-600 font-medium">

            <li><a href="/home" class="hover:text-green-600 transition">Home</a></li>
            <li><a href="/menu" class="hover:text-green-600 transition">Menu</a></li>
            <li><a href="/reservasi" class="hover:text-green-600 transition">Reservasi</a></li>
            <li><a href="/response" class="hover:text-green-600 transition">Response</a></li>
            <li><a href="/promo" class="hover:text-green-600 transition">Promo</a></li>
            <li><a href="/about" class="hover:text-green-600 transition">About Us</a></li>
            <li><a href="/store" class="hover:text-green-600 transition">Store</a></li>

        </ul>

        <!-- ACTION -->
        <div class="flex items-center gap-3">

            <!-- TABLE -->
            @if(session('table_number'))
            <div class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold border border-green-200 shadow-sm">
                Meja {{ session('table_number') }}
            </div>

            <a href="/change-table"
               class="text-red-500 hover:text-red-600 font-medium transition">
                Ganti
            </a>
            @endif

            <!-- CART -->
            <a href="/cart"
               class="relative bg-green-600 text-white px-5 py-2 rounded-full hover:bg-green-700 transition shadow-md">

                Cart

                @php
                    $cartCount = 0;
                    $cart = \App\Models\Cart::where('session_id', session()->getId())->first();

                    if ($cart) {
                        $cartCount = $cart->items->sum('quantity');
                    }
                @endphp

                @if($cartCount > 0)
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full shadow">
                    {{ $cartCount }}
                </span>
                @endif

            </a>

            <!-- LOGIN -->
            <a href="/login"
               class="bg-gray-900 text-white px-5 py-2 rounded-full hover:bg-gray-800 transition shadow-sm">
                Login
            </a>

        </div>

    </div>

</nav>

<!-- CONTENT -->
<main class="pt-28">

    @yield('content')

</main>

</body>
</html>