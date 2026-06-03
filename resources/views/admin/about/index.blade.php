@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    About Us Management

</h1>

@if(session('success'))

<div class="bg-green-100 p-4 rounded-xl mb-5">

    {{ session('success') }}

</div>

@endif

<form
    action="/admin/about"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-10 rounded-3xl shadow-xl">

    @csrf

    <input
        type="text"
        name="cafe_name"
        value="{{ $about->cafe_name ?? '' }}"
        placeholder="Nama Cafe"
        class="w-full border p-4 rounded-xl mb-5">

    <textarea
        name="description"
        class="w-full border p-4 rounded-xl mb-5"
        rows="6">{{ $about->description ?? '' }}</textarea>

    <input
        type="text"
        name="address"
        value="{{ $about->address ?? '' }}"
        placeholder="Alamat"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="text"
        name="phone"
        value="{{ $about->phone ?? '' }}"
        placeholder="Nomor HP"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="email"
        name="email"
        value="{{ $about->email ?? '' }}"
        placeholder="Email"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="file"
        name="image"
        class="mb-5">

    <button
        class="bg-orange-500 text-white px-8 py-4 rounded-xl">

        Simpan

    </button>

</form>

@endsection