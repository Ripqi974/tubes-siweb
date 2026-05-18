@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-20">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-5xl font-bold mb-4">
            Table Reservation
        </h1>

        <p class="text-xl">
            Reservasi tempat terbaik untuk pengalaman nongkrong Anda
        </p>

    </div>

</section>

<!-- Reservation Form -->
<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-10">

            <h2 class="text-4xl font-bold text-gray-800 mb-10 text-center">

                Reservation Form

            </h2>

            <form class="space-y-8">

                <!-- Name -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Full Name
                    </label>

                    <input type="text"
                        placeholder="Enter your name"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Phone -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Phone Number
                    </label>

                    <input type="text"
                        placeholder="Enter your phone number"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Date -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Reservation Date
                    </label>

                    <input type="date"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Time -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Reservation Time
                    </label>

                    <input type="time"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- People -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Total People
                    </label>

                    <input type="number"
                        placeholder="Total people"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Notes -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Notes
                    </label>

                    <textarea rows="5"
                        placeholder="Additional notes..."
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>

                </div>

                <!-- Button -->
                <button
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-xl font-semibold transition">

                    Reserve Now

                </button>

            </form>

        </div>

    </div>

</section>

@endsection