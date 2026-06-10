@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900">
            Store Management
        </h1>

        <p class="text-green-700 mt-2">
            Kelola cabang dan informasi toko cafe
        </p>

    </div>

    <a href="/admin/store/create"
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-4 rounded-2xl shadow-lg transition">

        + Add Store

    </a>

</div>

<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-green-100">

    <div class="bg-gradient-to-r from-green-600 to-emerald-500 px-8 py-5">

        <h2 class="text-2xl font-bold text-white">
            Daftar Cabang Cafe
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-green-50">

                <tr>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Store Name
                    </th>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Phone
                    </th>

                    <th class="p-5 text-left text-green-900 font-bold">
                        Open Hours
                    </th>

                    <th class="p-5 text-center text-green-900 font-bold">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($stores as $store)

                <tr class="border-b border-green-100 hover:bg-green-50 transition">

                    <td class="p-5">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">

                                🏪

                            </div>

                            <span class="font-semibold text-gray-800">

                                {{ $store->store_name }}

                            </span>

                        </div>

                    </td>

                    <td class="p-5 text-gray-700">

                        {{ $store->phone }}

                    </td>

                    <td class="p-5">

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                            {{ $store->open_hour }}

                        </span>

                    </td>

                    <td class="p-5 text-center">

                        <form
                            action="/admin/store/{{ $store->id }}"
                            method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus data store ini?')">

                            @csrf
                            @method('DELETE')

                            <button
                                class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl shadow transition">

                                Delete

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="4" class="text-center py-12">

                        <div class="flex flex-col items-center">

                            <div class="text-6xl mb-4">
                                🏪
                            </div>

                            <p class="text-gray-500 text-lg">

                                Belum ada data store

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