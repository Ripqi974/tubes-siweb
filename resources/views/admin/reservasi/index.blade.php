@extends('layouts.admin')

@section('content')

<div class="max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-10">

        <div>

            <h1 class="text-5xl font-bold text-green-900 mb-2">
                Reservasi Pelanggan
            </h1>

            <p class="text-green-700">
                Kelola dan konfirmasi reservasi pelanggan cafe
            </p>

        </div>

        <div class="bg-green-100 text-green-800 px-5 py-3 rounded-2xl font-semibold shadow-sm">
            Total Reservasi: {{ $reservasis->count() }}
        </div>

    </div>

    {{-- Success Alert --}}
    @if(session('success'))

    <div class="bg-green-100 border border-green-300 text-green-800 p-5 rounded-2xl mb-8 shadow-sm">

        <div class="flex items-center gap-3">

            <span class="text-2xl">
                ✅
            </span>

            <span class="font-medium">
                {{ session('success') }}
            </span>

        </div>

    </div>

    @endif

    {{-- Table --}}
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-green-100">

        <div class="bg-gradient-to-r from-green-600 to-emerald-500 p-6">

            <h2 class="text-2xl font-bold text-white">
                Data Reservasi
            </h2>

            <p class="text-green-100 mt-1">
                Daftar reservasi pelanggan yang masuk
            </p>

        </div>

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-green-50">

                    <tr>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Nama
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            No HP
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Jumlah Orang
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Tanggal
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Jam
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Status
                        </th>

                        <th class="p-5 text-left text-green-900 font-bold">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($reservasis as $reservasi)

                    <tr class="border-b hover:bg-green-50 transition">

                        <td class="p-5 font-semibold text-gray-800">
                            {{ $reservasi->name }}
                        </td>

                        <td class="p-5 text-gray-700">
                            {{ $reservasi->phone }}
                        </td>

                        <td class="p-5">
                            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full font-semibold">
                                {{ $reservasi->total_people }} Orang
                            </span>
                        </td>

                        <td class="p-5 text-gray-700">
                            {{ \Carbon\Carbon::parse($reservasi->reservation_date)->format('d M Y') }}
                        </td>

                        <td class="p-5 text-gray-700">
                            {{ $reservasi->reservation_time }}
                        </td>

                        <td class="p-5">

                            @if($reservasi->status == 'pending')

                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full font-medium">
                                    Pending
                                </span>

                            @elseif($reservasi->status == 'approved')

                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full font-medium">
                                    Approved
                                </span>

                            @elseif($reservasi->status == 'completed')

                                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full font-medium">
                                    Completed
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full font-medium">
                                    Rejected
                                </span>

                            @endif

                        </td>

                        <td class="p-5">

                            <form
                                action="/admin/reservasi/{{ $reservasi->id }}"
                                method="POST"
                                class="flex items-center gap-2">

                                @csrf
                                @method('PUT')

                                <select
                                    name="status"
                                    class="border border-green-200 rounded-xl px-4 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">

                                    <option value="pending"
                                        {{ $reservasi->status == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="approved"
                                        {{ $reservasi->status == 'approved' ? 'selected' : '' }}>
                                        Approved
                                    </option>

                                    <option value="rejected"
                                        {{ $reservasi->status == 'rejected' ? 'selected' : '' }}>
                                        Rejected
                                    </option>

                                    <option value="completed"
                                        {{ $reservasi->status == 'completed' ? 'selected' : '' }}>
                                        Completed
                                    </option>

                                </select>

                                <button
                                    type="submit"
                                    class="bg-gradient-to-r from-green-600 to-emerald-500 hover:from-green-700 hover:to-emerald-600 text-white px-5 py-2 rounded-xl font-medium shadow">

                                    Update

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="7" class="p-10 text-center text-gray-500">

                            Tidak ada data reservasi

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection