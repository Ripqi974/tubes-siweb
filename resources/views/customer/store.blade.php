@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100">

    <div class="container mx-auto px-6">

        <h1 class="text-5xl font-bold text-center mb-16">

            Find Our Store

        </h1>

        <div class="grid md:grid-cols-3 gap-8">

            @foreach($stores as $store)

            <div class="bg-white p-8 rounded-3xl shadow-xl">

                <h2 class="text-2xl font-bold mb-4">

                    {{ $store->store_name }}

                </h2>

                <p class="mb-3">

                    📍 {{ $store->address }}

                </p>

                <p class="mb-3">

                    ☎ {{ $store->phone }}

                </p>

                <p class="mb-5">

                    🕒 {{ $store->open_hour }}

                </p>

                <a
                    href="{{ $store->maps_link }}"
                    target="_blank"
                    class="bg-orange-500 text-white px-5 py-3 rounded-xl">

                    Open Maps

                </a>

            </div>

            @endforeach

        </div>

    </div>

</section>

@endsection