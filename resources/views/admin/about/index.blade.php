@extends('layouts.admin')

@section('content')

<div class="mb-10">

    <h1 class="text-5xl font-extrabold text-green-800 mb-3">

        About Us Management

    </h1>

    <p class="text-gray-600 text-lg">

        Kelola informasi profil cafe, kontak, dan identitas bisnis Anda.

    </p>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-2xl mb-6 shadow-sm">

    ✅ {{ session('success') }}

</div>

@endif

<div class="bg-gradient-to-br from-green-50 to-amber-50 rounded-3xl shadow-xl p-10">

    <form
        action="/admin/about"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <!-- Nama Cafe -->
        <div class="mb-6">

            <label class="block text-green-800 font-semibold mb-2">

                Nama Cafe

            </label>

            <input
                type="text"
                name="cafe_name"
                value="{{ $about->cafe_name ?? '' }}"
                placeholder="Masukkan nama cafe"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-green-500 rounded-2xl px-5 py-4">

        </div>

        <!-- Deskripsi -->
        <div class="mb-6">

            <label class="block text-green-800 font-semibold mb-2">

                Deskripsi Cafe

            </label>

            <textarea
                name="description"
                rows="6"
                placeholder="Masukkan deskripsi cafe..."
                class="w-full border border-green-200 focus:border-green-500 focus:ring-green-500 rounded-2xl px-5 py-4">{{ $about->description ?? '' }}</textarea>

        </div>

        <!-- Alamat -->
        <div class="mb-6">

            <label class="block text-green-800 font-semibold mb-2">

                Alamat

            </label>

            <input
                type="text"
                name="address"
                value="{{ $about->address ?? '' }}"
                placeholder="Masukkan alamat cafe"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-green-500 rounded-2xl px-5 py-4">

        </div>

        <!-- Nomor HP -->
        <div class="mb-6">

            <label class="block text-green-800 font-semibold mb-2">

                Nomor HP

            </label>

            <input
                type="text"
                name="phone"
                value="{{ $about->phone ?? '' }}"
                placeholder="08xxxxxxxxxx"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-green-500 rounded-2xl px-5 py-4">

        </div>

        <!-- Email -->
        <div class="mb-6">

            <label class="block text-green-800 font-semibold mb-2">

                Email

            </label>

            <input
                type="email"
                name="email"
                value="{{ $about->email ?? '' }}"
                placeholder="cafe@email.com"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-green-500 rounded-2xl px-5 py-4">

        </div>

        <!-- Upload Gambar -->
        <div class="mb-8">

            <label class="block text-green-800 font-semibold mb-2">

                Foto Cafe

            </label>

            <input
                type="file"
                name="image"
                class="w-full border border-green-200 rounded-2xl p-3 bg-white">

        </div>

        @if(!empty($about->image))

        <div class="mb-8">

            <p class="font-semibold text-green-800 mb-3">

                Preview Gambar Saat Ini

            </p>

            <img
                src="{{ asset('storage/'.$about->image) }}"
                class="w-64 rounded-3xl shadow-lg">

        </div>

        @endif

        <!-- Button -->
        <button
            type="submit"
            class="bg-green-700 hover:bg-green-800 text-white font-semibold px-10 py-4 rounded-2xl shadow-lg transition duration-300">

            💾 Simpan Perubahan

        </button>

    </form>

</div>

@endsection