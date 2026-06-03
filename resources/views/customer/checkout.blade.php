@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <h1 class="text-5xl font-bold text-gray-800 mb-10">
            Checkout
        </h1>

        <div class="grid md:grid-cols-2 gap-10">

            {{-- Form Checkout --}}
            <div class="bg-white p-10 rounded-3xl shadow-xl">

                <form action="/checkout" method="POST">

                    @csrf

                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Customer Name
                        </label>

                        <input
                            type="text"
                            name="customer_name"
                            required
                            class="w-full border rounded-xl px-5 py-4">

                    </div>

                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Phone Number
                        </label>

                        <input
                            type="text"
                            name="phone"
                            required
                            class="w-full border rounded-xl px-5 py-4">

                    </div>

                    {{-- Table Number --}}
                    <div class="mb-6">

                        <label class="block mb-3 font-semibold">
                            Table Number
                        </label>

                        <input
                            type="text"
                            value="{{ session('table_number', 'Belum Scan QR') }}"
                            readonly
                            class="w-full bg-gray-100 border rounded-xl px-5 py-4">

                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-8">

                        <label class="block mb-3 font-semibold">
                            Payment Method
                        </label>

                        <select
                            name="payment_method"
                            required
                            class="w-full border rounded-xl px-5 py-4">

                            <option value="Cash">
                                Cash
                            </option>

                            <option value="QRIS">
                                QRIS
                            </option>

                        </select>

                    </div>

                    {{-- Total Payment --}}
                    <div class="bg-orange-50 border border-orange-200 rounded-xl p-5 mb-8">

                        @php
                            $total = 0;
                        @endphp

                        @foreach($cart->items as $item)
                            @php
                                $total += $item->menu->price * $item->quantity;
                            @endphp
                        @endforeach

                        <h3 class="text-xl font-bold text-orange-600">
                            Total Pembayaran
                        </h3>

                        <p class="text-3xl font-bold mt-2">
                            Rp {{ number_format($total) }}
                        </p>

                    </div>

                    <button
                        type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-5 rounded-xl text-xl font-semibold transition">

                        Place Order

                    </button>

                </form>

            </div>

            {{-- Order Summary --}}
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

                    <div class="flex justify-between items-center border-b py-5">

                        <div class="flex items-center gap-4">

                            <img
                                src="{{ asset('storage/'.$item->menu->image) }}"
                                class="w-20 h-20 rounded-xl object-cover">

                            <div>

                                <h3 class="font-bold text-xl">
                                    {{ $item->menu->name }}
                                </h3>

                                <p class="text-gray-500">
                                    Qty : {{ $item->quantity }}
                                </p>

                                <p class="text-sm text-gray-400">
                                    Rp {{ number_format($item->menu->price) }}
                                </p>

                            </div>

                        </div>

                        <h3 class="font-bold text-orange-500">
                            Rp {{ number_format($subtotal) }}
                        </h3>

                    </div>

                @endforeach

                <div class="mt-10">

                    <h2 class="text-4xl font-bold text-right text-orange-500">

                        Rp {{ number_format($total) }}

                    </h2>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection