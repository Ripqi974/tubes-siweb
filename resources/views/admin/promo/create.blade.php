@extends('layouts.admin')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-8">

        <h1 class="text-5xl font-bold text-green-900 mb-3">
            Tambah Promo Baru
        </h1>

        <p class="text-green-700 text-lg">
            Buat promo menarik untuk meningkatkan penjualan cafe.
        </p>

    </div>

    <!-- Card Form -->
    <div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden">

        <!-- Header Card -->
        <div class="bg-gradient-to-r from-green-600 to-emerald-500 px-8 py-6">

            <h2 class="text-2xl font-bold text-white">
                Informasi Promo
            </h2>

            <p class="text-green-100 mt-1">
                Lengkapi detail promo yang akan ditampilkan kepada pelanggan.
            </p>

        </div>

        <!-- Form -->
        <form
            action="/admin/promo"
            method="POST"
            enctype="multipart/form-data"
            class="p-8">

            @csrf

            <!-- Judul Promo -->
            <div class="mb-6">

                <label class="block text-green-900 font-semibold mb-2">
                    Judul Promo
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="Contoh: Diskon 20% Weekend"
                    class="w-full border border-green-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-green-400 focus:border-green-400 outline-none">

            </div>

            <!-- Deskripsi -->
            <div class="mb-6">

                <label class="block text-green-900 font-semibold mb-2">
                    Deskripsi Promo
                </label>

                <textarea
                    name="description"
                    rows="5"
                    placeholder="Masukkan detail promo..."
                    class="w-full border border-green-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-green-400 focus:border-green-400 outline-none"></textarea>

            </div>

            <!-- Upload Gambar -->
            <div class="mb-6">

                <label class="block text-green-900 font-semibold mb-2">
                    Banner Promo
                </label>

                <input
                    type="file"
                    name="image"
                    class="w-full border border-green-200 rounded-xl px-5 py-4 bg-green-50">

                <p class="text-sm text-gray-500 mt-2">
                    Upload gambar promo dengan kualitas terbaik.
                </p>

            </div>

            <!-- Tanggal -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">

                <!-- Start Date -->
                <div>

                    <label class="block text-green-900 font-semibold mb-2">
                        Tanggal Mulai
                    </label>

                    <input
                        type="date"
                        name="start_date"
                        class="w-full border border-green-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-green-400 focus:border-green-400 outline-none">

                </div>

                <!-- End Date -->
                <div>

                    <label class="block text-green-900 font-semibold mb-2">
                        Tanggal Berakhir
                    </label>

                    <input
                        type="date"
                        name="end_date"
                        class="w-full border border-green-200 rounded-xl px-5 py-4 focus:ring-2 focus:ring-green-400 focus:border-green-400 outline-none">

                </div>

            </div>

            <!-- Button -->
            <div class="flex gap-4">

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-4 rounded-xl transition duration-300 shadow-lg">

                    Simpan Promo

                </button>

                <a
                    href="/admin/promo"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold px-8 py-4 rounded-xl transition duration-300">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection