@extends('layouts.admin')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Header -->
    <div class="mb-10">

        <h1 class="text-5xl font-bold text-green-900 mb-3">
            Tambah User
        </h1>

        <p class="text-green-700">
            Tambahkan akun admin atau staff baru ke dalam sistem.
        </p>

    </div>

    <!-- Form Card -->
    <div class="bg-gradient-to-br from-green-50 to-white border border-green-100 p-10 rounded-3xl shadow-xl">

        <form action="/admin/users" method="POST">

            @csrf

            <!-- Nama -->
            <div class="mb-6">

                <label class="block mb-3 font-semibold text-green-800">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="name"
                    placeholder="Masukkan nama lengkap"
                    class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-green-200 focus:border-green-500 transition">

            </div>

            <!-- Email -->
            <div class="mb-6">

                <label class="block mb-3 font-semibold text-green-800">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email"
                    class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-green-200 focus:border-green-500 transition">

            </div>

            <!-- Password -->
            <div class="mb-8">

                <label class="block mb-3 font-semibold text-green-800">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:ring-4 focus:ring-green-200 focus:border-green-500 transition">

            </div>

            <!-- Button -->
            <div class="flex gap-4">

                <button
                    type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg transition">

                    Simpan User

                </button>

                <a href="/admin/users"
                    class="bg-green-100 hover:bg-green-200 text-green-800 px-8 py-4 rounded-2xl font-semibold transition">

                    Kembali

                </a>

            </div>

        </form>

    </div>

</div>

@endsection