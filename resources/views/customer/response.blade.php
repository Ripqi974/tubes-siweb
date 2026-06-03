@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto bg-white p-10 rounded-3xl shadow-xl">

            <h1 class="text-5xl font-bold text-center mb-10">

                Customer Feedback

            </h1>

            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-8">

                    {{ session('success') }}

                </div>

            @endif

            <form action="/response" method="POST">

                @csrf

                <div class="mb-6">

                    <label class="block mb-2">

                        Name

                    </label>

                    <input
                        type="text"
                        name="name"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div class="mb-6">

                    <label class="block mb-2">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div class="mb-6">

                    <label class="block mb-2">

                        Feedback Type

                    </label>

                    <select
                        name="type"
                        class="w-full border rounded-xl px-4 py-3">

                        <option value="food">
                            Kritik Makanan
                        </option>

                        <option value="drink">
                            Kritik Minuman
                        </option>

                        <option value="new_menu">
                            Usulan Menu Baru
                        </option>

                    </select>

                </div>

                <div class="mb-6">

                    <label class="block mb-2">

                        Menu Name

                    </label>

                    <input
                        type="text"
                        name="menu_name"
                        class="w-full border rounded-xl px-4 py-3">

                </div>

                <div class="mb-8">

                    <label class="block mb-2">

                        Message

                    </label>

                    <textarea
                        name="message"
                        rows="6"
                        class="w-full border rounded-xl px-4 py-3"></textarea>

                </div>

                <button
                    class="bg-orange-500 text-white px-8 py-4 rounded-xl">

                    Submit Feedback

                </button>

            </form>

        </div>

    </div>

</section>

@endsection