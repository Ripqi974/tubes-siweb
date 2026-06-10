@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="mb-8">

    <h1 class="text-4xl font-bold text-green-900">
        Customer Feedback
    </h1>

    <p class="text-green-700 mt-2">
        Kritik, saran, dan masukan pelanggan CafeMeet
    </p>

</div>

<!-- Feedback List -->
<div class="space-y-6">

    <!-- Feedback Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-green-100 p-8 hover:shadow-2xl transition">

        <div class="flex justify-between items-start mb-6">

            <div>

                <h2 class="text-2xl font-bold text-green-900">
                    Sandy
                </h2>

                <p class="text-green-700 mt-1">
                    Favorite Menu : Cappuccino
                </p>

            </div>

            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold">

                ⭐ 5

            </span>

        </div>

        <div class="bg-green-50 rounded-2xl p-5 mb-5">

            <p class="text-gray-700 leading-relaxed">

                Cafe sangat nyaman dan kopinya enak.
                Semoga bisa menambahkan lebih banyak dessert.

            </p>

        </div>

        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5">

            <h3 class="font-bold text-amber-700 mb-2">

                Suggested Menu

            </h3>

            <p class="text-gray-700">

                Tiramisu Cake

            </p>

        </div>

    </div>

    <!-- Feedback Card -->
    <div class="bg-white rounded-3xl shadow-xl border border-green-100 p-8 hover:shadow-2xl transition">

        <div class="flex justify-between items-start mb-6">

            <div>

                <h2 class="text-2xl font-bold text-green-900">
                    Dwi
                </h2>

                <p class="text-green-700 mt-1">
                    Favorite Menu : Pizza
                </p>

            </div>

            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-semibold">

                ⭐ 4

            </span>

        </div>

        <div class="bg-green-50 rounded-2xl p-5 mb-5">

            <p class="text-gray-700 leading-relaxed">

                Tempat nyaman untuk nongkrong dan meeting.
                Pelayanan sangat ramah.

            </p>

        </div>

        <div class="bg-amber-50 border border-amber-100 rounded-2xl p-5">

            <h3 class="font-bold text-amber-700 mb-2">

                Suggested Menu

            </h3>

            <p class="text-gray-700">

                Korean Garlic Bread

            </p>

        </div>

    </div>

</div>

@endsection