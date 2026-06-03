@extends('layouts.admin')

@section('content')

<div class="flex justify-between mb-10">

    <h1 class="text-5xl font-bold">

        Promo Management

    </h1>

    <a href="/admin/promo/create"
        class="bg-orange-500 text-white px-6 py-3 rounded-xl">

        Tambah Promo

    </a>

</div>

<table class="w-full bg-white shadow rounded-xl">

    <thead>

        <tr>

            <th class="p-4">Judul</th>

            <th class="p-4">Periode</th>

            <th class="p-4">Aksi</th>

        </tr>

    </thead>

    <tbody>

        @foreach($promos as $promo)

        <tr class="border-b">

            <td class="p-4">

                {{ $promo->title }}

            </td>

            <td class="p-4">

                {{ $promo->start_date }}

                -

                {{ $promo->end_date }}

            </td>

            <td class="p-4">

                <form
                    action="/admin/promo/{{ $promo->id }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-red-500 text-white px-4 py-2 rounded">

                        Hapus

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection