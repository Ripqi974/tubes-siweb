@extends('layouts.admin')

@section('content')

<div class="flex justify-between mb-10">

    <h1 class="text-5xl font-bold">

        Store Management

    </h1>

    <a href="/admin/store/create"
        class="bg-orange-500 text-white px-6 py-3 rounded-xl">

        Add Store

    </a>

</div>

<table class="w-full bg-white rounded-3xl shadow-xl">

    <thead>

        <tr>

            <th class="p-4">Store</th>

            <th class="p-4">Phone</th>

            <th class="p-4">Hours</th>

            <th class="p-4">Action</th>

        </tr>

    </thead>

    <tbody>

        @foreach($stores as $store)

        <tr class="border-b">

            <td class="p-4">

                {{ $store->store_name }}

            </td>

            <td class="p-4">

                {{ $store->phone }}

            </td>

            <td class="p-4">

                {{ $store->open_hour }}

            </td>

            <td class="p-4">

                <form
                    action="/admin/store/{{ $store->id }}"
                    method="POST">

                    @csrf
                    @method('DELETE')

                    <button
                        class="bg-red-500 text-white px-4 py-2 rounded">

                        Delete

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection