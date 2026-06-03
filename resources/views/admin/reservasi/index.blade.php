@extends('layouts.admin')

@section('content')

<div class="container mx-auto">

    <h1 class="text-4xl font-bold mb-8">
        Data Reservasi
    </h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-5">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-100">

                <tr>

                    <th class="p-4 text-left">Nama</th>

                    <th class="p-4 text-left">No HP</th>

                    <th class="p-4 text-left">Jumlah Orang</th>

                    <th class="p-4 text-left">Tanggal</th>

                    <th class="p-4 text-left">Jam</th>

                    <th class="p-4 text-left">Status</th>

                    <th class="p-4 text-left">Aksi</th>

                </tr>

            </thead>

            <tbody>

                @foreach($reservasis as $reservasi)

                <tr class="border-b">

                    <td class="p-4">
                        {{ $reservasi->name }}
                    </td>

                    <td class="p-4">
                        {{ $reservasi->phone }}
                    </td>

                    <td class="p-4">
                        {{ $reservasi->total_people }}
                    </td>

                    <td class="p-4">
                        {{ $reservasi->reservation_date }}
                    </td>

                    <td class="p-4">
                        {{ $reservasi->reservation_time }}
                    </td>

                    <td class="p-4">
                        {{ $reservasi->status }}
                    </td>

                    <td class="p-4">

                        <form
                            action="/admin/reservasi/{{ $reservasi->id }}"
                            method="POST">

                            @csrf
                            @method('PUT')

                            <select
                                name="status"
                                class="border rounded px-3 py-2">

                                <option value="pending">
                                    Pending
                                </option>

                                <option value="approved">
                                    Approved
                                </option>

                                <option value="rejected">
                                    Rejected
                                </option>

                                <option value="completed">
                                    Completed
                                </option>

                            </select>

                            <button
                                class="bg-orange-500 text-white px-4 py-2 rounded ml-2">

                                Update

                            </button>

                        </form>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection