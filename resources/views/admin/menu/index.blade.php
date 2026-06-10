@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900 mb-3">
            Manage Menu
        </h1>

        <p class="text-green-700">
            Kelola menu cafe dengan tampilan modern dan segar
        </p>

    </div>

    <a href="{{ route('menu.create') }}"
        class="bg-green-700 hover:bg-green-800 text-white px-6 py-4 rounded-2xl shadow-lg transition">

        + Add Menu

    </a>

</div>

<div class="bg-gradient-to-r from-green-700 to-emerald-600 rounded-3xl p-8 text-white shadow-xl mb-8">

    <h2 class="text-3xl font-bold mb-2">
        Menu Management
    </h2>

    <p class="text-green-100">
        Tambah, edit, dan kelola seluruh menu cafe dengan mudah.
    </p>

</div>

<div class="bg-white rounded-3xl shadow-xl overflow-hidden">

    <div class="bg-green-50 px-8 py-6 border-b">

        <h2 class="text-2xl font-bold text-green-900">
            Daftar Menu Cafe
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-green-100 text-green-900">

                    <th class="text-left py-5 px-6">
                        Image
                    </th>

                    <th class="text-left py-5 px-6">
                        Menu Name
                    </th>

                    <th class="text-left py-5 px-6">
                        Category
                    </th>

                    <th class="text-left py-5 px-6">
                        Price
                    </th>

                    <th class="text-center py-5 px-6">
                        Action
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($menus as $menu)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="px-6 py-5">

                        <img
                            src="{{ asset('storage/' . $menu->image) }}"
                            class="w-24 h-24 object-cover rounded-2xl shadow">

                    </td>

                    <td class="px-6 py-5">

                        <div class="font-bold text-gray-800 text-lg">

                            {{ $menu->name }}

                        </div>

                        <div class="text-sm text-gray-500">

                            {{ Str::limit($menu->description, 50) }}

                        </div>

                    </td>

                    <td class="px-6 py-5">

                        <span class="bg-green-100 text-green-800 px-4 py-2 rounded-full text-sm font-semibold">

                            {{ $menu->category->name }}

                        </span>

                    </td>

                    <td class="px-6 py-5">

                        <span class="font-bold text-green-700 text-lg">

                            Rp {{ number_format($menu->price) }}

                        </span>

                    </td>

                    <td class="px-6 py-5 text-center">

                        <div class="flex justify-center gap-3">

                            <a href="{{ route('menu.edit', $menu->id) }}"
                                class="bg-green-700 hover:bg-green-800 text-white px-5 py-2 rounded-xl shadow">

                                Edit

                            </a>

                            <form
                                action="{{ route('menu.destroy', $menu->id) }}"
                                method="POST"
                                class="inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus menu ini?')"
                                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl shadow">

                                    Delete

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@endsection