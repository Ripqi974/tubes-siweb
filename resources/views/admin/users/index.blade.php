@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900 mb-2">
            User Management
        </h1>

        <p class="text-green-700">
            Kelola seluruh pengguna yang terdaftar dalam sistem.
        </p>

    </div>

    <a href="/admin/users/create"
       class="bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-2xl shadow-lg font-semibold transition">

        + Tambah User

    </a>

</div>

@if(session('success'))

<div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-5 rounded-2xl shadow mb-8">

    {{ session('success') }}

</div>

@endif

<div class="bg-gradient-to-br from-green-50 to-white border border-green-100 rounded-3xl shadow-xl overflow-hidden">

    <div class="p-6 border-b border-green-100">

        <h2 class="text-2xl font-bold text-green-900">

            Daftar Pengguna

        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-green-100">

                <tr>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Nama
                    </th>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Email
                    </th>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Status
                    </th>

                    <th class="p-5 text-center text-green-900 font-bold">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($users as $user)

                <tr class="border-b border-green-100 hover:bg-green-50 transition">

                    <td class="p-5 font-medium text-gray-800">

                        {{ $user->name }}

                    </td>

                    <td class="p-5 text-gray-700">

                        {{ $user->email }}

                    </td>

                    <td class="p-5">

                        @if($user->email_verified_at)

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                ✓ Verified

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                                ✕ Belum Verifikasi

                            </span>

                        @endif

                    </td>

                    <td class="p-5">

                        <div class="flex justify-center gap-3">

                            <a
                                href="/admin/users/{{ $user->id }}/edit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl transition">

                                Edit

                            </a>

                            <form
                                action="/admin/users/{{ $user->id }}"
                                method="POST"
                                class="inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus user ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl transition">

                                    Hapus

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection