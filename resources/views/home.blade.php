@extends('layouts.app')

@section('content')

<section
    class="relative min-h-screen bg-cover bg-center"
    style="background-image: url('/assets/Riau Caffe1.jpeg');"
>

    {{-- Overlay gelap --}}
    <div class="absolute inset-0 bg-black/50"></div>

    {{-- Navbar --}}
    <nav class="relative z-20 flex justify-between items-center px-8 py-6">

        {{-- Logo --}}
        <div>
            <img
                src="/assets/logo.png"
                alt="Logo"
                class="w-12 h-12 object-contain"
            >
        </div>

        {{-- Menu kanan --}}
        <div class="flex items-center gap-8 text-white text-sm">

            <a
                href="/reservation"
                class="hover:text-yellow-400 transition"
            >
                Reservation
            </a>

            <a
                href="/admin"
                class="hover:text-yellow-400 transition"
            >
                Admin
            </a>

        </div>

    </nav>

    {{-- Hero Content --}}
    <div class="relative z-10 flex flex-col items-center justify-center text-center min-h-screen px-6">

        <h1 class="text-6xl md:text-7xl font-light text-white drop-shadow-lg">
            Riau 20 Meet & Eat
        </h1>

        <p class="text-2xl text-gray-200 mt-2 drop-shadow-md">
            Brewed for Your Moment
        </p>

        {{-- Button + pilihan --}}
        <div class="flex items-center gap-4 mt-10">

            {{-- Reservation --}}
            <a
                href="/reservation"
                class="border border-white text-white px-6 py-3 rounded-full hover:bg-white hover:text-black transition duration-300"
            >
                Reservation
            </a>

            {{-- Get Started --}}
            <a
                href="/menus"
                class="bg-[#4b3621] text-white px-8 py-3 rounded-full shadow-lg hover:scale-105 hover:bg-[#6b4a2f] transition duration-300"
            >
                Get Started
            </a>

            {{-- Admin --}}
            <a
                href="/admin"
@endsection