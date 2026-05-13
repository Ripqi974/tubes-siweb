@extends('layouts.app')

@section('content')

<h1 class="text-4xl font-bold mb-8">
    Edit Menu
</h1>

<form
    action="{{ route('menus.update', $menu->id) }}"
    method="POST"
    enctype="multipart/form-data"
    class="space-y-6 max-w-xl"
>
    @csrf
    @method('PUT')

    <div>
        <label>Name</label>
        <input
            type="text"
            name="name"
            value="{{ $menu->name }}"
            class="w-full text-black p-3 rounded"
        >
    </div>

    <div>
        <label>Description</label>
        <textarea
            name="description"
            class="w-full text-black p-3 rounded"
        >{{ $menu->description }}</textarea>
    </div>

    <div>
        <label>Price</label>
        <input
            type="number"
            name="price"
            value="{{ $menu->price }}"
            class="w-full text-black p-3 rounded"
        >
    </div>

    <div>
        <label>Category</label>

        <select
            name="category_id"
            class="w-full text-black p-3 rounded"
       