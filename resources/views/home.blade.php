@extends('layouts.app')

@section('content')

<section class="text-center py-20">
    <h1 class="text-5xl font-bold mb-6">
        Where Taste Meets Aesthetic
    </h1>

    <p class="text-gray-300 max-w-2xl mx-auto">
        Enjoy delicious food with modern atmosphere.
    </p>
</section>

<section class="py-12">
    <h2 class="text-3xl font-bold mb-8">Popular Menu</h2>

    <div class="grid md:grid-cols-3 gap-8">
        @foreach($menus as $menu)
            <div class="bg-gray-900 rounded-xl overflow-hidden">

                <img
                    src="{{ asset('storage/' . $menu->image) }}"
                    class="w-full h-60 object-cover"
                >

                <div class="p-5">
                    <h3 class="text-xl font-bold">
                        {{ $menu->name }}
                    </h3>

                    <p class="text-gray-400 mt-2">
                        {{ $menu->description }}
                    </p>

                    <p class="mt-4 text-yellow-400 font-bold">
                        Rp {{ number_format($menu->price) }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-12">
    <h2 class="text-3xl font-bold mb-8">Promo</h2>

    <div class="grid md:grid-cols-2 gap-8">
        @foreach($promos as $promo)
            <div class="bg-gray-900 rounded-xl overflow-hidden">

                <img
                    src="{{ asset('storage/' . $promo->image) }}"
                    class="w-full h-56 object-cover"
                >

                <div class="p-5">
                    <h3 class="text-2xl font-bold">
                        {{ $promo->title }}
                    </h3>

                    <p class="text-gray-400 mt-2">
                        {{ $promo->description }}
                    </p>
                </div>
            </div>
        @endforeach
    </div>
</section>

@endsection