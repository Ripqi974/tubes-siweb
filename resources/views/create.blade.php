@extends('layouts.app')

@section('content')

<h1 class="text-4xl font-bold mb-8">
    Add Menu
</h1>

<form
    action="{{ route('menus.store') }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-6 max-w-xl"
>
    @csrf

    <div>
        <label>Name</label>
        <input
            type="text"
            name="name"
            class="w-full text-black p-3 rounded"
        >
    </div>

    <div>
        <label>Description</label>
        <textarea
            name="description"
            class="w-full text-black p-3 rounded"
        ></textarea>
    </div>

    <div>
        <label>Price</label>
        <input
            type="number"
            name="price"
            class="w-full text-black p-3 rounded"
        >
    </div>

    <div>
        <label>Category</label>

        <select
            name="category_id"
            class="w-full text-black p-3 rounded"
        >
            @foreach($categories as $category)
                <option value="{{ $category->id }}">
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Image</label>

        <input
            type="file"
            name="image"
            class="w-full"
        >
    </div>

    <button class="bg-yellow-500 text-black px-6 py-3 rounded-lg">
        Save
    </button>
</form>

@endsection