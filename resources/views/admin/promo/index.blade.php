@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-gray-800 mb-2">
            Promo Management
        </h1>

        <p class="text-green-700">
            Kelola promo dan penawaran spesial cafe
        </p>

    </div>

    <a href="/admin/promo/create"
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl shadow-lg transition duration-300">

        + Tambah Promo

    </a>

</div>

<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-green-100">

    <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-8 py-6 border-b border-green-100">

        <h2 class="text-2xl font-bold text-green-800">
            Daftar Promo Aktif
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-green-50">

                    <th class="p-5 text-left font-semibold text-green-800">
                        Judul Promo
                    </th>

                    <th class="p-5 text-left font-semibold text-green-800">
                        Periode Promo
                    </th>

                    <th class="p-5 text-center font-semibold text-green-800">
                        Status
                    </th>

                    <th class="p-5 text-center font-semibold text-green-800">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($promos as $promo)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="p-5">

                        <div class="font-semibold text-gray-800">
                            {{ $promo->title }}
                        </div>

                    </td>

                    <td class="p-5 text-gray-600">

                        {{ \Carbon\Carbon::parse($promo->start_date)->format('d M Y') }}

                        -

                        {{ \Carbon\Carbon::parse($promo->end_date)->format('d M Y') }}

                    </td>

                    <td class="p-5 text-center">

                        @if(now()->between($promo->start_date, $promo->end_date))

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                                Aktif
                            </span>

                        @elseif(now()->lt($promo->start_date))

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">
                                Akan Datang
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                                Berakhir
                            </span>

                        @endif

                    </td>

                    <td class="p-5 text-center">

                        <form
                            action="/admin/promo/{{ $promo->id }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus promo ini?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl shadow transition">

                                Hapus

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center py-10 text-gray-500">

                        Belum ada promo yang tersedia

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection