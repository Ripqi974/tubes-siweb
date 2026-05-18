@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-gray-800 mb-3">
            Manage Menu
        </h1>

        <p class="text-gray-600">
            Kelola menu cafe
        </p>

    </div>

    <a href="{{ route('menu.create') }}"
        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-4 rounded-xl">

        Add Menu

    </a>

</div>

<div class="bg-white rounded-3xl shadow-xl p-10 overflow-x-auto">

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-4">Image</th>
                <th class="text-left py-4">Name</th>
                <th class="text-left py-4">Category</th>
                <th class="text-left py-4">Price</th>
                <th class="text-left py-4">Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($menus as $menu)

            <tr class="border-b">

                <td class="py-5">

                    <img src="{{ asset('storage/' . $menu->image) }}"
                        class="w-20 h-20 object-cover rounded-xl">

                </td>

                <td>
                    {{ $menu->name }}
                </td>

                <td>
                    {{ $menu->category->name }}
                </td>

                <td>
                    Rp {{ number_format($menu->price) }}
                </td>

                <td class="space-x-3">

                    <a href="{{ route('menu.edit', $menu->id) }}"
                        class="bg-blue-500 text-white px-4 py-2 rounded-lg">

                        Edit

                    </a>

                    <form action="{{ route('menu.destroy', $menu->id) }}"
                        method="POST"
                        class="inline">

                        @csrf
                        @method('DELETE')

                        <button
                            class="bg-red-500 text-white px-4 py-2 rounded-lg">

                            Delete

                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection