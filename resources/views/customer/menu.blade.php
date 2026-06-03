@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-20">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-5xl font-bold mb-4">
            Our Menu
        </h1>

        <p class="text-xl">
            Nikmati menu terbaik dari CafeMeet
        </p>

    </div>

</section>

<!-- Download PDF -->
<section class="py-10 bg-white">

    <div class="container mx-auto px-6 text-center">

        <a
            href="/menu/download/pdf"
            class="bg-red-500 hover:bg-red-600 text-white px-8 py-4 rounded-xl font-semibold transition">

            Download Menu PDF

        </a>

    </div>

</section>

<!-- Menu Section -->
<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-3 gap-10">

            @foreach($menus as $menu)

            <!-- Card -->
            <div class="bg-white rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition">

                <!-- Image -->
                <img src="{{ asset('storage/' . $menu->image) }}"
                    class="w-full h-64 object-cover">

                <!-- Content -->
                <div class="p-8">

                    <!-- Category -->
                    <span class="bg-orange-500 text-white px-4 py-2 rounded-lg text-sm">

                        {{ $menu->category->name }}

                    </span>

                    <!-- Name -->
                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">

                        {{ $menu->name }}

                    </h2>

                    <!-- Description -->
                    <p class="text-gray-600 leading-relaxed mb-6">

                        {{ $menu->description }}

                    </p>

                    <!-- Price -->
                    <h3 class="text-2xl font-bold text-orange-500 mb-8">

                        Rp {{ number_format($menu->price) }}

                    </h3>

                    <!-- Add To Cart -->
                    <form action="/cart/add/{{ $menu->id }}"
                        method="POST">

                        @csrf

                        <button
                            class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                            Add To Cart

                        </button>

                    </form>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection