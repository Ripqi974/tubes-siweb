@extends('layouts.customer')

@section('content')

<!-- HERO -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- GLOW -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-400/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10">
            🎁 Special Offers & Deals
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Promo Terbaru
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-2xl mx-auto mt-6">
            Dapatkan berbagai promo menarik dan penawaran spesial dari CafeMeet
        </p>

    </div>
</section>

<!-- PROMO -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        @if($promos->count())

        <div class="grid lg:grid-cols-3 md:grid-cols-2 gap-10">

            @foreach($promos as $promo)

            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl border border-green-50 transition duration-300">

                <!-- IMAGE -->
                @if($promo->image)
                <div class="overflow-hidden relative">

                    <img
                        src="{{ asset('storage/'.$promo->image) }}"
                        alt="{{ $promo->title }}"
                        class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">

                    <!-- badge -->
                    <div class="absolute top-4 left-4 bg-green-600 text-white text-xs px-4 py-2 rounded-full shadow">
                        Promo Aktif
                    </div>

                </div>
                @endif

                <!-- CONTENT -->
                <div class="p-6">

                    <h2 class="text-2xl font-bold text-gray-800 group-hover:text-green-700 transition">
                        {{ $promo->title }}
                    </h2>

                    <p class="text-gray-600 leading-relaxed mt-3 min-h-[80px]">
                        {{ $promo->description }}
                    </p>

                    <!-- DATE CARD -->
                    <div class="mt-6 bg-green-50 border border-green-100 rounded-2xl p-4">

                        <div class="flex justify-between text-sm">

                            <span>
                                Mulai:
                                <span class="text-green-700 font-semibold">
                                    {{ \Carbon\Carbon::parse($promo->start_date)->format('d M Y') }}
                                </span>
                            </span>

                        </div>

                        <div class="flex justify-between text-sm mt-2">

                            <span>
                                Berakhir:
                                <span class="text-green-700 font-semibold">
                                    {{ \Carbon\Carbon::parse($promo->end_date)->format('d M Y') }}
                                </span>
                            </span>

                        </div>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

        @else

        <!-- EMPTY STATE -->
        <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-20 text-center">

            <div class="text-7xl mb-6">🎁</div>

            <h2 class="text-3xl font-bold text-gray-700 mb-3">
                Belum Ada Promo
            </h2>

            <p class="text-gray-500">
                Saat ini belum tersedia promo terbaru dari CafeMeet.
            </p>

        </div>

        @endif

    </div>

</section>

@endsection