@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-gray-800 mb-3">
            Manage Promo
        </h1>

        <p class="text-gray-600">
            Kelola promo CafeMeet
        </p>

    </div>

    <button
        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-4 rounded-xl font-semibold transition">

        Add Promo

    </button>

</div>

<!-- Promo Cards -->
<div class="grid md:grid-cols-3 gap-10">

    <!-- Promo 1 -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
            class="w-full h-64 object-cover">

        <div class="p-8">

            <span class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                50% OFF
            </span>

            <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                Cappuccino Promo
            </h2>

            <p class="text-gray-600 mb-8">
                Promo spesial cappuccino hingga 50%
            </p>

            <div class="flex gap-4">

                <button
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl">

                    Delete

                </button>

            </div>

        </div>

    </div>

    <!-- Promo 2 -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <img src="https://images.unsplash.com/photo-1517248135467-4c7edcad34c4"
            class="w-full h-64 object-cover">

        <div class="p-8">

            <span class="bg-red-500 text-white px-4 py-2 rounded-lg text-sm">
                BUY 1 GET 1
            </span>

            <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                Burger Combo
            </h2>

            <p class="text-gray-600 mb-8">
                Buy 1 Get 1 Burger spesial weekend
            </p>

            <div class="flex gap-4">

                <button
                    class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-xl">

                    Edit

                </button>

                <button
                    class="flex-1 bg-red-500 hover:bg-red-600 text-white py-3 rounded-xl">

                    Delete

                </button>

            </div>

        </div>

    </div>

</div>

@endsection