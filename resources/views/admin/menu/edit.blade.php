@extends('layouts.admin')

@section('content')

<div class="mb-10">

    <h1 class="text-5xl font-extrabold text-green-800 mb-3">

        Edit Menu

    </h1>

    <p class="text-gray-600 text-lg">

        Perbarui informasi menu cafe dengan mudah.

    </p>

</div>

<div
    class="bg-gradient-to-br from-green-50 via-white to-amber-50 p-10 rounded-3xl shadow-xl">

    <form
        action="{{ route('menu.update', $menu->id) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <!-- Category -->

        <div class="mb-6">

            <label
                class="block mb-3 font-semibold text-green-800">

                Category

            </label>

            <select
                name="category_id"
                class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-500">

                @foreach($categories as $category)

                <option
                    value="{{ $category->id }}"
                    {{ $menu->category_id == $category->id ? 'selected' : '' }}>

                    {{ $category->name }}

                </option>

                @endforeach

            </select>

        </div>

        <!-- Menu Name -->

        <div class="mb-6">

            <label
                class="block mb-3 font-semibold text-green-800">

                Menu Name

            </label>

            <input
                type="text"
                name="name"
                value="{{ $menu->name }}"

                class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-500">

        </div>

        <!-- Description -->

        <div class="mb-6">

            <label
                class="block mb-3 font-semibold text-green-800">

                Description

            </label>

            <textarea
                name="description"
                rows="5"

                class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-500">{{ $menu->description }}</textarea>

        </div>

        <!-- Price -->

        <div class="mb-6">

            <label
                class="block mb-3 font-semibold text-green-800">

                Price

            </label>

            <input
                type="number"
                name="price"
                value="{{ $menu->price }}"

                class="w-full border border-green-200 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-500">

        </div>

        <!-- Current Image -->

        <div class="mb-8">

            <label
                class="block mb-3 font-semibold text-green-800">

                Current Image

            </label>

            <div
                class="bg-white p-4 rounded-3xl shadow-md inline-block">

                <img
                    src="{{ asset('storage/' . $menu->image) }}"
                    class="w-56 rounded-2xl">

            </div>

        </div>

        <!-- Upload New Image -->

        <div class="mb-8">

            <label
                class="block mb-3 font-semibold text-green-800">

                Upload New Image

            </label>

            <input
                type="file"
                name="image"

                class="w-full border border-green-200 bg-white rounded-2xl px-5 py-4">

        </div>

        <!-- Action Buttons -->

        <div class="flex gap-4">

            <button
                type="submit"

                class="bg-green-700 hover:bg-green-800 text-white px-8 py-4 rounded-2xl shadow-lg hover:shadow-xl transition duration-300">

                ✏️ Update Menu

            </button>

            <a
                href="{{ route('menu.index') }}"

                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-8 py-4 rounded-2xl transition">

                Cancel

            </a>

        </div>

    </form>

</div>

@endsection