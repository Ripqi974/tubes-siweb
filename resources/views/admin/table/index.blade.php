@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <h1 class="text-5xl font-bold">

        QR Table Management

    </h1>

    <form action="/admin/table/generate"
          method="POST">

        @csrf

        <button
            class="bg-orange-500 text-white px-6 py-3 rounded-xl">

            Generate Table

        </button>

    </form>

</div>

<div class="grid md:grid-cols-4 gap-8">

    @foreach($tables as $table)

    <div class="bg-white p-6 rounded-3xl shadow text-center">

        <h2 class="text-2xl font-bold mb-4">

            {{ $table->table_number }}

        </h2>

        {!! QrCode::size(180)->generate(
            url('/scan/'.$table->table_number)
        ) !!}

    </div>

    @endforeach

</div>

@endsection