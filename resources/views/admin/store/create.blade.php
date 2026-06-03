@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    Add Store

</h1>

<form
    action="/admin/store"
    method="POST"
    class="bg-white p-10 rounded-3xl shadow-xl">

    @csrf

    <input
        type="text"
        name="store_name"
        placeholder="Store Name"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="text"
        name="address"
        placeholder="Address"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="text"
        name="phone"
        placeholder="Phone"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="text"
        name="open_hour"
        placeholder="08:00 - 22:00"
        class="w-full border p-4 rounded-xl mb-5">

    <input
        type="text"
        name="maps_link"
        placeholder="Google Maps URL"
        class="w-full border p-4 rounded-xl mb-5">

    <button
        class="bg-orange-500 text-white px-8 py-4 rounded-xl">

        Save Store

    </button>

</form>

@endsection