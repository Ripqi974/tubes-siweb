@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900">
            Customer Feedback
        </h1>

        <p class="text-green-700 mt-2">
            Kelola kritik, saran, dan masukan pelanggan cafe
        </p>

    </div>

    <div class="bg-green-100 text-green-800 px-6 py-3 rounded-2xl font-semibold shadow">

        Total Feedback :
        {{ $responses->count() }}

    </div>

</div>

<!-- Card Table -->
<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-green-100">

    <!-- Header Table -->
    <div class="bg-gradient-to-r from-green-700 to-emerald-600 p-6">

        <h2 class="text-2xl font-bold text-white">
            Daftar Feedback Pelanggan
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-green-50">

                <tr>

                    <th class="text-left p-5 font-bold text-green-900">
                        Nama
                    </th>

                    <th class="text-left p-5 font-bold text-green-900">
                        Jenis
                    </th>

                    <th class="text-left p-5 font-bold text-green-900">
                        Menu
                    </th>

                    <th class="text-left p-5 font-bold text-green-900">
                        Pesan
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($responses as $response)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="p-5 font-semibold text-gray-800">

                        {{ $response->name }}

                    </td>

                    <td class="p-5">

                        @if(strtolower($response->type) == 'kritik')

                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Kritik

                            </span>

                        @elseif(strtolower($response->type) == 'saran')

                            <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Saran

                            </span>

                        @else

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                {{ $response->type }}

                            </span>

                        @endif

                    </td>

                    <td class="p-5">

                        @if($response->menu_name)

                            <span class="bg-green-100 text-green-800 px-3 py-2 rounded-xl">

                                {{ $response->menu_name }}

                            </span>

                        @else

                            <span class="text-gray-400 italic">
                                Tidak terkait menu
                            </span>

                        @endif

                    </td>

                    <td class="p-5 text-gray-700">

                        {{ $response->message }}

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="p-10 text-center">

                        <div class="flex flex-col items-center">

                            <div class="text-6xl mb-3">
                                💬
                            </div>

                            <h3 class="text-xl font-bold text-gray-600">
                                Belum Ada Feedback
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Data feedback pelanggan akan muncul di sini.
                            </p>

                        </div>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection