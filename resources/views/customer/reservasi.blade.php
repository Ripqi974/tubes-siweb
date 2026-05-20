@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="max-w-3xl mx-auto bg-white rounded-3xl shadow-xl p-10">

            <h1 class="text-5xl font-bold text-gray-800 mb-10 text-center">

                Table Reservation

            </h1>

            @if(session('success'))

                <div class="bg-green-100 text-green-700 p-5 rounded-xl mb-8">

                    {{ session('success') }}

                </div>

            @endif

            <form action="/reservasi"
                method="POST">

                @csrf

                <div class="mb-6">

                    <label class="block mb-3 font-semibold">

                        Full Name

                    </label>

                    <input type="text"
                        name="name"
                        class="w-full border rounded-xl px-5 py-4">

                </div>

                <div class="mb-6">

                    <label class="block mb-3 font-semibold">

                        Phone Number

                    </label>

                    <input type="text"
                        name="phone"
                        class="w-full border rounded-xl px-5 py-4">

                </div>

                <div class="mb-6">

                    <label class="block mb-3 font-semibold">

                        Total People

                    </label>

                    <input type="number"
                        name="total_people"
                        class="w-full border rounded-xl px-5 py-4">

                </div>

                <div class="mb-6">

                    <label class="block mb-3 font-semibold">

                        Reservation Date

                    </label>

                    <input type="date"
                        name="reservation_date"
                        class="w-full border rounded-xl px-5 py-4">

                </div>

                <div class="mb-6">

                    <label class="block mb-3 font-semibold">

                        Reservation Time

                    </label>

                    <input type="time"
                        name="reservation_time"
                        class="w-full border rounded-xl px-5 py-4">

                </div>

                <div class="mb-10">

                    <label class="block mb-3 font-semibold">

                        Notes

                    </label>

                    <textarea
                        name="notes"
                        rows="5"
                        class="w-full border rounded-xl px-5 py-4"></textarea>

                </div>

                <button
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-5 rounded-xl text-xl">

                    Reserve Table

                </button>

            </form>

        </div>

    </div>

</section>

@endsection