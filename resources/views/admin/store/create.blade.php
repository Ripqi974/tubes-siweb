@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="mb-10">

    <h1 class="text-5xl font-bold text-green-900">
        Tambah Cabang Cafe
    </h1>

    <p class="text-green-700 mt-3">
        Tambahkan informasi cabang baru yang akan ditampilkan kepada pelanggan.
    </p>

</div>

<!-- Form -->
<div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden">

    <!-- Header Card -->
    <div class="bg-gradient-to-r from-green-700 to-emerald-600 px-8 py-6">

        <h2 class="text-2xl font-bold text-white">
            Informasi Cabang
        </h2>

    </div>

    <form
        action="/admin/store"
        method="POST"
        class="p-10">

        @csrf

        <!-- Store Name -->
        <div class="mb-6">

            <label class="block mb-2 font-semibold text-green-900">
                Nama Cabang
            </label>

            <input
                type="text"
                name="store_name"
                placeholder="Contoh: CafeMeet Cabang Bandung"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-2xl px-5 py-4">

        </div>

        <!-- Address -->
        <div class="mb-6">

            <label class="block mb-2 font-semibold text-green-900">
                Alamat
            </label>

            <input
                type="text"
                name="address"
                placeholder="Masukkan alamat cabang"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-2xl px-5 py-4">

        </div>

        <!-- Phone -->
        <div class="mb-6">

            <label class="block mb-2 font-semibold text-green-900">
                Nomor Telepon
            </label>

            <input
                type="text"
                name="phone"
                placeholder="08xxxxxxxxxx"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-2xl px-5 py-4">

        </div>

        <!-- Open Hour -->
        <div class="mb-6">

            <label class="block mb-2 font-semibold text-green-900">
                Jam Operasional
            </label>

            <input
                type="text"
                name="open_hour"
                placeholder="08:00 - 22:00"
                class="w-full border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-2xl px-5 py-4">

        </div>

        <!-- Maps -->
        <div class="mb-8">

            <label class="block mb-2 font-semibold text-green-900">
                Link Google Maps
            </label>

            <input
                type="text"
                name="maps_link"
                placeholder="https://maps.google.com/..."
                class="w-full border border-green-200 focus:border-green-500 focus:ring-2 focus:ring-green-200 rounded-2xl px-5 py-4">

        </div>

        <!-- Button -->
        <div class="flex gap-4">

            <button
                type="submit"
                class="bg-gradient-to-r from-green-700 to-emerald-600 hover:from-green-800 hover:to-emerald-700 text-white font-semibold px-8 py-4 rounded-2xl shadow-lg transition">

                Simpan Cabang

            </button>

            <a href="/admin/store"
                class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold px-8 py-4 rounded-2xl transition">

                Kembali

            </a>

        </div>

    </form>

</div>

@endsection