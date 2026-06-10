@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-4xl font-bold text-green-900">
            Manage Promo
        </h1>

        <p class="text-green-700 mt-2">
            Kelola promo dan penawaran spesial CafeMeet
        </p>

    </div>

    <a href="/admin/promo/create"
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg transition">

        + Add Promo

    </a>

</div>

<!-- Promo Cards -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

    <!-- Promo 1 -->
    <div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden hover:shadow-2xl transition">

        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
            class="w-full h-56 object-cover">

        <div class="p-6">

            <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                50% OFF
            </span>

            <h2 class="text-2xl font-bold text-green-900 mt-5">
                Cappuccino Promo
            </h2>

            <p class="text-gray-600 mt-3 mb-6">
                Promo spesial cappuccino hingga 50% untuk pelanggan setia CafeMeet.
            </p>

            <div class="flex gap-3">

                <button
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl font-medium transition">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-medium transition">

                    Delete

                </button>

            </div>

        </div>

    </div>

    <!-- Promo 2 -->
    <div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden hover:shadow-2xl transition">

        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
            class="w-full h-56 object-cover">

        <div class="p-6">

            <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-semibold">
                BUY 1 GET 1
            </span>

            <h2 class="text-2xl font-bold text-green-900 mt-5">
                Burger Combo
            </h2>

            <p class="text-gray-600 mt-3 mb-6">
                Nikmati promo Buy 1 Get 1 Burger spesial setiap akhir pekan.
            </p>

            <div class="flex gap-3">

                <button
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl font-medium transition">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl font-medium transition">

                    Delete

                </button>

            </div>

        </div>

    </div>

</div>

@endsection