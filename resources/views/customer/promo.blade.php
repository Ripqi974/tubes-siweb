@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-20">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-5xl font-bold mb-4">
            Special Promo
        </h1>

        <p class="text-xl">
            Nikmati berbagai promo menarik dari CafeMeet
        </p>

    </div>

</section>

<!-- Promo Section -->
<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10">

            <!-- Promo Card 1 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition">

                <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <span class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                        50% OFF
                    </span>

                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                        Cappuccino Promo
                    </h2>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Nikmati cappuccino premium dengan diskon spesial hingga 50%.
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        Claim Promo

                    </button>

                </div>

            </div>

            <!-- Promo Card 2 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition">

                <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <span class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                        BUY 1 GET 1
                    </span>

                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                        Burger Combo
                    </h2>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Beli satu burger gratis satu khusus akhir pekan.
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        Claim Promo

                    </button>

                </div>

            </div>

            <!-- Promo Card 3 -->
            <div class="bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition">

                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <span class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                        FREE DESSERT
                    </span>

                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                        Coffee Package
                    </h2>

                    <p class="text-gray-600 leading-relaxed mb-6">
                        Setiap pembelian coffee package mendapatkan dessert gratis.
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        Claim Promo

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection