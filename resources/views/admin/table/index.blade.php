@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900">

            QR Table Management

        </h1>

        <p class="text-green-700 mt-2">

            Generate dan kelola QR Code untuk setiap meja cafe.

        </p>

    </div>

    <form action="/admin/table/generate"
          method="POST">

        @csrf

        <button
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl shadow-lg transition duration-300">

            + Generate Table

        </button>

    </form>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-800 px-6 py-4 rounded-2xl mb-8">

    {{ session('success') }}

</div>

@endif

@if($tables->count() > 0)

<div class="grid md:grid-cols-3 lg:grid-cols-4 gap-8">

    @foreach($tables as $table)

    <div class="bg-gradient-to-br from-green-50 to-white border border-green-100 rounded-3xl shadow-lg hover:shadow-xl transition duration-300 p-6 text-center">

        <div class="mb-5">

            <span class="inline-block bg-green-100 text-green-800 px-4 py-2 rounded-full font-bold">

                Meja {{ $table->table_number }}

            </span>

        </div>

        <div class="flex justify-center mb-5">

            {!! QrCode::size(180)->generate(
                url('/scan/'.$table->table_number)
            ) !!}

        </div>

        <div class="border-t border-green-100 pt-4">

            <p class="text-sm text-gray-600">

                Scan QR ini untuk melakukan pemesanan langsung dari meja.

            </p>
        </div>

    </div>

    @endforeach

</div>

@else

<div class="bg-white rounded-3xl shadow-lg border border-green-100 p-12 text-center">

    <div class="text-6xl mb-4">

        🍽️

    </div>

    <h2 class="text-2xl font-bold text-green-900 mb-3">

        Belum Ada Data Meja

    </h2>

    <p class="text-gray-600 mb-6">

        Klik tombol "Generate Table" untuk membuat QR Code meja secara otomatis.

    </p>

    <form action="/admin/table/generate"
          method="POST">

        @csrf

        <button
            class="bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-2xl shadow-lg transition duration-300">

            Generate Sekarang

        </button>

    </form>

</div>

@endif

@endsection