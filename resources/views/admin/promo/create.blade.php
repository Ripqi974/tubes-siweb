@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    Tambah Promo

</h1>

<form
    action="/admin/promo"
    method="POST"
    enctype="multipart/form-data"
    class="bg-white p-10 rounded-3xl shadow-xl">

    @csrf

    <input
        type="text"
        name="title"
        placeholder="Judul Promo"
        class="w-full border p-4 rounded-xl mb-5">

    <textarea
        name="description"
        placeholder="Deskripsi Promo"
        class="w-full border p-4 rounded-xl mb-5"></textarea>

    <input
        type="file"
        name="image"
        class="mb-5">

    <input
        type="date"
        name="start_date"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="date"
        name="end_date"
        class="w-full border p-4 rounded-xl mb-5">

    <button
        class="bg-orange-500 text-white px-8 py-4 rounded-xl">

        Simpan Promo

    </button>

</form>

@endsection