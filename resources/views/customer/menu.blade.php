@extends('layouts.customer')

@section('content')

@if(session('success'))
<div class="max-w-6xl mx-auto px-6 mt-6">
    <div class="bg-green-100 border border-green-200 text-green-700 px-6 py-4 rounded-2xl shadow-sm">
        {{ session('success') }}
    </div>
</div>
@endif

<!-- HERO -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- BACKGROUND GLOW -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-400/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10">
            🌿 Fresh & Premium Selection
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Discover Our Menu
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-3xl mx-auto mt-6 leading-relaxed">
            Nikmati berbagai pilihan kopi premium, makanan berkualitas,
            dan minuman segar yang dibuat dengan bahan terbaik setiap hari.
        </p>

        <div class="mt-10">
            <a href="/menu/download/pdf"
               class="bg-white text-green-800 px-8 py-4 rounded-2xl font-semibold hover:bg-green-50 transition shadow-lg">
                📄 Download Menu PDF
            </a>
        </div>

    </div>
</section>

<!-- FLOATING STATS -->
<section class="relative -mt-16 z-20">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl p-8 text-center shadow-sm hover:shadow-xl transition">
                <h2 class="text-4xl font-bold text-green-700">{{ $menus->count() }}+</h2>
                <p class="text-gray-600 mt-2">Menu Pilihan</p>
            </div>

            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl p-8 text-center shadow-sm hover:shadow-xl transition">
                <h2 class="text-4xl font-bold text-green-700">Fresh</h2>
                <p class="text-gray-600 mt-2">Daily Ingredients</p>
            </div>

            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl p-8 text-center shadow-sm hover:shadow-xl transition">
                <h2 class="text-4xl font-bold text-green-700">Premium</h2>
                <p class="text-gray-600 mt-2">Coffee Selection</p>
            </div>

        </div>

    </div>

</section>

<!-- MENU -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        <div class="text-center mb-16">

            <h2 class="text-5xl font-bold text-gray-800">
                Signature Menu
            </h2>

            <p class="text-gray-500 mt-4 max-w-2xl mx-auto">
                Pilihan menu terbaik yang paling disukai pelanggan CafeMeet
            </p>

        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            @foreach($menus as $menu)

            <div class="group bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl border border-green-50 transition duration-300">

                <!-- IMAGE -->
                <div class="overflow-hidden">
                    <img src="{{ asset('storage/' . $menu->image) }}"
                         class="w-full h-64 object-cover group-hover:scale-110 transition duration-500">
                </div>

                <!-- CONTENT -->
                <div class="p-6">

                    <span class="inline-block bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-medium">
                        {{ $menu->category->name }}
                    </span>

                    <h3 class="text-2xl font-bold text-gray-800 mt-4 group-hover:text-green-700 transition">
                        {{ $menu->name }}
                    </h3>

                    <p class="text-gray-500 mt-3 text-sm leading-relaxed">
                        {{ $menu->description }}
                    </p>

                    <div class="flex items-center justify-between mt-6">

                        <div>
                            <p class="text-xs text-gray-400">Starting From</p>
                            <h4 class="text-2xl font-bold text-green-700">
                                Rp {{ number_format($menu->price) }}
                            </h4>
                        </div>

                        <form action="/cart/add/{{ $menu->id }}" method="POST">
                            @csrf
                            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold shadow-md transition">
                                Add To Cart
                            </button>
                        </form>

                    </div>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

<!-- CTA -->
<section class="relative bg-gradient-to-r from-green-700 to-emerald-700 py-24 overflow-hidden">

    <div class="absolute -top-40 left-0 w-[500px] h-[500px] bg-white/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <h2 class="text-5xl font-bold text-white mb-6">
            Ready To Order?
        </h2>

        <p class="text-green-100 text-xl mb-10 max-w-2xl mx-auto">
            Temukan menu favorit Anda dan nikmati pengalaman terbaik bersama CafeMeet.
        </p>

        <a href="/cart"
           class="bg-white text-green-800 px-10 py-4 rounded-2xl font-bold hover:bg-green-50 transition shadow-lg">

            View Cart

        </a>

    </div>

</section>

@endsection