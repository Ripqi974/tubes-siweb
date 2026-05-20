@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <h1 class="text-5xl font-bold text-gray-800 mb-10">

            Checkout

        </h1>

        <div class="grid md:grid-cols-2 gap-10">

            <!-- Form -->
            <div class="bg-white p-10 rounded-3xl shadow-xl">

                <form action="/checkout" method="POST">

                    @csrf

                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Customer Name
                        </label>

                        <input type="text"
                            name="customer_name"
                            class="w-full border rounded-xl px-5 py-4">

                    </div>

                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Phone
                        </label>

                        <input type="text"
                            name="phone"
                            class="w-full border rounded-xl px-5 py-4">

                    </div>

                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Table Number
                        </label>

                        <input type="text"
                            name="table_number"
                            class="w-full border rounded-xl px-5 py-4">

                    </div>

                    <div class="mb-10">

                        <label class="block mb-3 font-semibold">
                            Payment Method
                        </label>

                        <select name="payment_method"
                            class="w-full border rounded-xl px-5 py-4">

                            <option value="Cash">
                                Cash
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                        </select>

                    </div>

                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-5 rounded-xl text-xl">

                        Place Order

                    </button>

                </form>

            </div>

            <!-- Summary -->
            <div class="bg-white p-10 rounded-3xl shadow-xl">

                <h2 class="text-3xl font-bold mb-8">

                    Order Summary

                </h2>

                @php
                    $total = 0;
                @endphp

                @foreach($cart->items as $item)

                    @php
                        $subtotal = $item->menu->price * $item->quantity;
                        $total += $subtotal;
                    @endphp

                    <div class="flex justify-between border-b py-5">

                        <div>

                            <h3 class="font-bold text-xl">

                                {{ $item->menu->name }}

                            </h3>

                            <p class="text-gray-500">

                                Qty: {{ $item->quantity }}

                            </p>

                        </div>

                        <h3 class="font-bold text-orange-500">

                            Rp {{ number_format($subtotal) }}

                        </h3>

                    </div>

                @endforeach

                <div class="mt-10">

                    <h2 class="text-4xl font-bold text-right">

                        Total:
                        Rp {{ number_format($total) }}

                    </h2>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection