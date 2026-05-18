@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-24">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-6xl font-bold mb-6">
            Find A Store
        </h1>

        <p class="text-xl">
            Temukan lokasi CafeMeet terdekat dari Anda
        </p>

    </div>

</section>

<!-- Store List -->
<section class="py-24 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10">

            <!-- Store 1 -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        CafeMeet Jakarta
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Jl. Sudirman No. 20 Jakarta
                    </p>

                    <p class="text-gray-600 mb-8">
                        Open : 08:00 - 23:00
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        View Location

                    </button>

                </div>

            </div>

            <!-- Store 2 -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                <img src="https://images.unsplash.com/photo-1521017432531-fbd92d768814"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        CafeMeet Bandung
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Jl. Braga No. 10 Bandung
                    </p>

                    <p class="text-gray-600 mb-8">
                        Open : 09:00 - 24:00
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        View Location

                    </button>

                </div>

            </div>

            <!-- Store 3 -->
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085"
                    class="w-full h-64 object-cover">

                <div class="p-8">

                    <h2 class="text-3xl font-bold text-gray-800 mb-4">
                        CafeMeet Surabaya
                    </h2>

                    <p class="text-gray-600 mb-4">
                        Jl. Tunjungan No. 18 Surabaya
                    </p>

                    <p class="text-gray-600 mb-8">
                        Open : 08:00 - 22:00
                    </p>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        View Location

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection