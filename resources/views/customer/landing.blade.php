@extends('layouts.customer')

@section('content')

<section class="h-screen bg-cover bg-center flex items-center"
    style="background-image: url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085');">

    <div class="container mx-auto px-6">

        <div class="max-w-2xl text-white">

            <h1 class="text-6xl font-bold mb-6">
                Welcome To CafeMeet
            </h1>

            <p class="text-xl mb-8 leading-relaxed">
                Nikmati suasana cafe terbaik dengan makanan dan minuman berkualitas premium
                bersama teman dan keluarga Anda.
            </p>

            <div class="flex gap-4">

                <!-- Get Started -->
                <a href="/home"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-lg text-lg font-semibold transition">

                    Get Started

                </a>

                <!-- Login -->
                <a href="/login"
                    class="bg-white hover:bg-gray-200 text-black px-8 py-4 rounded-lg text-lg font-semibold transition">

                    Login Admin

                </a>

            </div>

        </div>

    </div>

</section>

@endsection