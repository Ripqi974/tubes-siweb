@extends('layouts.customer')

@section('content')

<!-- Hero Section -->
<section class="min-h-screen flex items-center bg-white">

    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-10 items-center">

        <!-- Left -->
        <div>

            <h1 class="text-5xl font-bold text-gray-800 leading-tight mb-6">

                Best Cafe For Your Daily Relaxation

            </h1>

            <p class="text-gray-600 text-lg leading-relaxed mb-8">

                CafeMeet menghadirkan pengalaman nongkrong terbaik dengan
                suasana nyaman, makanan berkualitas, dan kopi premium pilihan.

            </p>

            <a href="/menu"
                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg text-lg font-semibold transition">

                Explore Menu

            </a>

        </div>

        <!-- Right -->
        <div>

            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
                class="rounded-2xl shadow-2xl w-full"
                alt="Cafe">

        </div>

    </div>

</section>

<!-- About Section -->
<section class="py-24 bg-gray-100">

    <div class="container mx-auto px-6 text-center">

        <h2 class="text-4xl font-bold text-gray-800 mb-6">
            About CafeMeet
        </h2>

        <p class="max-w-3xl mx-auto text-gray-600 text-lg leading-relaxed">

            CafeMeet merupakan cafe modern yang menghadirkan suasana nyaman
            untuk bekerja, berkumpul, maupun bersantai bersama keluarga dan teman.

        </p>

    </div>

</section>

<!-- Featured Menu -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-6">

        <h2 class="text-4xl font-bold text-center text-gray-800 mb-16">

            Featured Menu

        </h2>

        <div class="grid md:grid-cols-3 gap-8">

            <!-- Card 1 -->
            <div class="bg-gray-100 rounded-2xl overflow-hidden shadow-lg">

                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                    class="w-full h-64 object-cover">

                <div class="p-6">

                    <h3 class="text-2xl font-bold mb-3">
                        Cappuccino
                    </h3>

                    <p class="text-gray-600 mb-4">
                        Kopi premium dengan rasa lembut dan creamy.
                    </p>

                    <button
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg transition">

                        Order Now

                    </button>

                </div>

            </div>

            <!-- Card 2 -->
            <div class="bg-gray-100 rounded-2xl overflow-hidden shadow-lg">

                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
                    class="w-full h-64 object-cover">

                <div class="p-6">

                    <h3 class="text-2xl font-bold mb-3">
                        Beef Burger
                    </h3>

                    <p class="text-gray-600 mb-4">
                        Burger spesial dengan daging premium berkualitas.
                    </p>

                    <button
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg transition">

                        Order Now

                    </button>

                </div>

            </div>

            <!-- Card 3 -->
            <div class="bg-gray-100 rounded-2xl overflow-hidden shadow-lg">

                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
                    class="w-full h-64 object-cover">

                <div class="p-6">

                    <h3 class="text-2xl font-bold mb-3">
                        Chocolate Latte
                    </h3>

                    <p class="text-gray-600 mb-4">
                        Minuman favorit dengan rasa coklat premium.
                    </p>

                    <button
                        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg transition">

                        Order Now

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

<!-- Promo Section -->
<section class="py-24 bg-orange-500">

    <div class="container mx-auto px-6 text-center text-white">

        <h2 class="text-5xl font-bold mb-6">

            Special Promo 50%

        </h2>

        <p class="text-xl mb-8">

            Dapatkan promo spesial setiap akhir pekan hanya di CafeMeet.

        </p>

        <a href="/promo"
            class="bg-white text-orange-500 px-8 py-4 rounded-lg font-bold hover:bg-gray-200 transition">

            View Promo

        </a>

    </div>

</section>

<!-- Footer -->
<footer class="bg-gray-900 text-white py-10">

    <div class="container mx-auto px-6 text-center">

        <h2 class="text-3xl font-bold mb-4">
            CafeMeet
        </h2>

        <p class="text-gray-400">
            © 2026 CafeMeet. All Rights Reserved.
        </p>

    </div>

</footer>

@endsection