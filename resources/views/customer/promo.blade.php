@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100">

    <div class="container mx-auto px-6">

        <h1 class="text-5xl font-bold text-center mb-16">

            Promo Terbaru

        </h1>

        <div class="grid md:grid-cols-3 gap-8">

            @foreach($promos as $promo)

            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                @if($promo->image)

                    <img
                        src="{{ asset('storage/'.$promo->image) }}"
                        class="w-full h-60 object-cover">

                @endif

                <div class="p-6">

                    <h2 class="text-2xl font-bold mb-3">

                        {{ $promo->title }}

                    </h2>

                    <p class="text-gray-600 mb-4">

                        {{ $promo->description }}

                    </p>

                    <p class="text-sm text-gray-500">

                        {{ $promo->start_date }}

                        -

                        {{ $promo->end_date }}

                    </p>

                </div>

            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection