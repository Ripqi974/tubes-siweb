@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-8">

    <div>

        <h1 class="text-4xl font-bold text-green-900">
            Manage Menu
        </h1>

        <p class="text-green-700 mt-2">
            Kelola semua menu cafe
        </p>

    </div>

    <a href="{{ route('menu.create') }}"
        class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold shadow-lg transition">

        + Add New Menu

    </a>

</div>

<!-- Table Container -->
<div class="bg-white rounded-3xl shadow-xl border border-green-100 overflow-hidden">

    <div class="bg-green-50 px-8 py-5 border-b border-green-100">

        <h2 class="text-xl font-bold text-green-900">
            Daftar Menu Cafe
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-green-50">

                <tr>

                    <th class="text-left px-6 py-4 text-green-900">
                        Image
                    </th>

                    <th class="text-left px-6 py-4 text-green-900">
                        Menu Name
                    </th>

                    <th class="text-left px-6 py-4 text-green-900">
                        Category
                    </th>

                    <th class="text-left px-6 py-4 text-green-900">
                        Price
                    </th>

                    <th class="text-left px-6 py-4 text-green-900">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($menus as $menu)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="px-6 py-4">

                        <img
                            src="{{ asset('storage/' . $menu->image) }}"
                            class="w-20 h-20 rounded-2xl object-cover shadow">

                    </td>

                    <td class="px-6 py-4 font-semibold text-gray-800">

                        {{ $menu->name }}

                    </td>

                    <td class="px-6 py-4 text-gray-600">

                        {{ $menu->category->name }}

                    </td>

                    <td class="px-6 py-4 font-bold text-green-700">

                        Rp {{ number_format($menu->price) }}

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex gap-2">

                            <a href="{{ route('menu.edit', $menu->id) }}"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-xl text-sm">

                                Edit

                            </a>

                            <form action="{{ route('menu.destroy', $menu->id) }}"
                                method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus menu ini?')">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl text-sm">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

                @if($menus->count() == 0)

                <tr>

                    <td colspan="5"
                        class="text-center py-12 text-gray-500">

                        Belum ada data menu

                    </td>

                </tr>

                @endif

            </tbody>

        </table>

    </div>

</div>

@endsection