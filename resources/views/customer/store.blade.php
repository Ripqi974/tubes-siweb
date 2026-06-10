@extends('layouts.customer')

@section('content')

<!-- HERO -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- glow background -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-400/20 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-300/10 blur-3xl rounded-full"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 text-white px-6 py-3 rounded-full backdrop-blur-md border border-white/10">
            📍 Store Locator
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Find CafeMeet Near You
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-2xl mx-auto mt-6">
            Kunjungi cabang CafeMeet terdekat dan nikmati pengalaman kopi premium terbaik kami.
        </p>

    </div>
</section>

<!-- STORE LIST -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        @if($stores->count())

        <div class="grid md:grid-cols-3 gap-10">

            @foreach($stores as $store)

            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition duration-300 border border-green-50">

                <!-- IMAGE -->
                <div class="relative overflow-hidden">

                    <img
                        src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
                        class="w-full h-56 object-cover group-hover:scale-110 transition duration-500">

                    <!-- badge -->
                    <div class="absolute top-4 left-4 bg-green-600 text-white text-xs px-4 py-2 rounded-full shadow">
                        CafeMeet Branch
                    </div>

                </div>

                <!-- CONTENT -->
                <div class="p-8">

                    <h2 class="text-2xl font-bold text-gray-800 group-hover:text-green-700 transition">
                        {{ $store->store_name }}
                    </h2>

                    <!-- INFO LIST -->
                    <div class="mt-6 space-y-4 text-gray-600 text-sm">

                        <div class="flex gap-3 items-start">
                            <span class="text-green-600">📍</span>
                            <span>{{ $store->address }}</span>
                        </div>

                        <div class="flex gap-3 items-center">
                            <span class="text-green-600">☎</span>
                            <span>{{ $store->phone }}</span>
                        </div>

                        <div class="flex gap-3 items-center">
                            <span class="text-green-600">🕒</span>
                            <span>{{ $store->open_hour }}</span>
                        </div>

                    </div>

                    <!-- ACTION -->
                    <div class="mt-8">

                        <a href="{{ $store->maps_link }}" target="_blank"
                           class="block text-center bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-semibold shadow-md transition">

                            Open in Google Maps

                        </a>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        @else

        <!-- EMPTY STATE -->
        <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-20 text-center">

            <div class="text-6xl mb-6">📍</div>

            <h2 class="text-3xl font-bold text-gray-700 mb-3">
                Store Belum Tersedia
            </h2>

            <p class="text-gray-500">
                Saat ini belum ada cabang CafeMeet yang aktif.
            </p>

        </div>

        @endif

    </div>

</section>

@endsection