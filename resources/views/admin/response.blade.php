@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="mb-10">

    <h1 class="text-5xl font-bold text-gray-800 mb-3">
        Customer Feedback
    </h1>

    <p class="text-gray-600">
        Kritik dan saran customer CafeMeet
    </p>

</div>

<!-- Feedback List -->
<div class="space-y-8">

    <!-- Feedback Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <div class="flex justify-between items-center mb-6">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Sandy
                </h2>

                <p class="text-gray-500">
                    Favorite Menu : Cappuccino
                </p>

            </div>

            <span class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                ⭐ 5
            </span>

        </div>

        <p class="text-gray-600 leading-relaxed mb-6">

            Cafe sangat nyaman dan kopinya enak.
            Semoga bisa menambahkan lebih banyak dessert.

        </p>

        <div class="bg-gray-100 rounded-2xl p-5">

            <h3 class="font-bold text-gray-800 mb-2">
                Suggested Menu
            </h3>

            <p class="text-gray-600">
                Tiramisu Cake
            </p>

        </div>

    </div>

    <!-- Feedback Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <div class="flex justify-between items-center mb-6">

            <div>

                <h2 class="text-2xl font-bold text-gray-800">
                    Dwi
                </h2>

                <p class="text-gray-500">
                    Favorite Menu : Pizza
                </p>

            </div>

            <span class="bg-orange-500 text-white px-4 py-2 rounded-lg">
                ⭐ 4
            </span>

        </div>

        <p class="text-gray-600 leading-relaxed mb-6">

            Tempat nyaman untuk nongkrong dan meeting.
            Pelayanan sangat ramah.

        </p>

        <div class="bg-gray-100 rounded-2xl p-5">

            <h3 class="font-bold text-gray-800 mb-2">
                Suggested Menu
            </h3>

            <p class="text-gray-600">
                Korean Garlic Bread
            </p>

        </div>

    </div>

</div>

@endsection