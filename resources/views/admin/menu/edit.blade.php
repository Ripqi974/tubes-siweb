@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold text-gray-800 mb-10">
    Edit Menu
</h1>

<form action="{{ route('menu.update', $menu->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-10 rounded-3xl shadow-xl">

    @csrf
    @method('PUT')

    <div class="mb-6">

        <label class="block mb-3 font-semibold">
            Category
        </label>

        <select name="category_id"
            class="w-full border rounded-xl px-5 py-4">

            @foreach($categories as $category)

            <option value="{{ $category->id }}"
                {{ $menu->category_id == $category->id ? 'selected' : '' }}>

                {{ $category->name }}

            </option>

            @endforeach

        </select>

    </div>

    <div class="mb-6">

        <label class="block mb-3 font-semibold">
            Menu Name
        </label>

        <input type="text"
            name="name"
            value="{{ $menu->name }}"
            class="w-full border rounded-xl px-5 py-4">

    </div>

    <div class="mb-6">

        <label class="block mb-3 font-semibold">
            Description
        </label>

        <textarea name="description"
            rows="5"
            class="w-full border rounded-xl px-5 py-4">{{ $menu->description }}</textarea>

    </div>

    <div class="mb-6">

        <label class="block mb-3 font-semibold">
            Price
        </label>

        <input type="number"
            name="price"
            value="{{ $menu->price }}"
            class="w-full border rounded-xl px-5 py-4">

    </div>

    <div class="mb-6">

        <label class="block mb-3 font-semibold">
            Current Image
        </label>

        <img src="{{ asset('storage/' . $menu->image) }}"
            class="w-40 rounded-xl">

    </div>

    <div class="mb-10">

        <label class="block mb-3 font-semibold">
            New Image
        </label>

        <input type="file"
            name="image"
            class="w-full border rounded-xl px-5 py-4">

    </div>

    <button
        class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-xl">

        Update Menu

    </button>

</form>

@endsection