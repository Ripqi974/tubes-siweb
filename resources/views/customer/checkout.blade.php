@extends('layouts.customer')

@section('content')

<section class="py-24 bg-[#f5fbf7] min-h-screen relative overflow-hidden">

    <!-- DECOR -->
    <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-green-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-green-100/40 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">

        <!-- HEADER -->
        <div class="mb-12">

            <h1 class="text-5xl font-bold text-gray-800 mb-3 tracking-tight">
                Checkout
            </h1>

            <p class="text-gray-600 text-lg">
                Lengkapi informasi pembayaran untuk menyelesaikan pesanan
            </p>

        </div>

        <div class="grid lg:grid-cols-3 gap-10">

            <!-- FORM -->
            <div class="lg:col-span-2">

                <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-10">

                    <form action="/checkout" method="POST">

                        @csrf

                        <!-- FORM GRID -->
                        <div class="grid md:grid-cols-2 gap-6">

                            <!-- NAME -->
                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    Nama Customer
                                </label>

                                <input
                                    type="text"
                                    name="customer_name"
                                    required
                                    class="w-full bg-white border border-green-100 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-200 focus:outline-none transition shadow-sm">
                            </div>

                            <!-- EMAIL -->
                            <div>
                                <label class="block mb-2 font-semibold text-gray-700">
                                    Email
                                </label>

                                <input
                                    type="email"
                                    name="customer_email"
                                    required
                                    placeholder="example@gmail.com"
                                    class="w-full bg-white border border-green-100 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-200 focus:outline-none transition shadow-sm">
                            </div>

                        </div>

                        <!-- INVOICE -->
                        <div class="mt-6">
                            <label class="block mb-2 font-semibold text-gray-700">
                                Invoice Number
                            </label>

                            <input
                                type="text"
                                readonly
                                value="Akan dibuat otomatis setelah checkout"
                                class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-5 py-4 text-gray-500">
                        </div>

                        <!-- TABLE -->
                        <div class="mt-6">
                            <label class="block mb-2 font-semibold text-gray-700">
                                Nomor Meja
                            </label>

                            <input
                                type="text"
                                readonly
                                value="{{ session('table_number', 'Belum Scan QR') }}"
                                class="w-full bg-green-50 border border-green-200 rounded-2xl px-5 py-4 text-green-700 font-semibold">
                        </div>

                        <!-- PAYMENT -->
                        <div class="mt-6">
                            <label class="block mb-2 font-semibold text-gray-700">
                                Metode Pembayaran
                            </label>

                            <select
                                name="payment_method"
                                required
                                class="w-full bg-white border border-green-100 rounded-2xl px-5 py-4 focus:border-green-500 focus:ring-green-200">

                                <option value="">Pilih Metode Pembayaran</option>
                                <option value="Cash">Cash</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Transfer">Transfer Bank</option>

                            </select>
                        </div>

                        <!-- TOTAL CARD -->
                        @php
                            $total = 0;
                        @endphp

                        @foreach($cart->items as $item)
                            @php
                                $total += $item->menu->price * $item->quantity;
                            @endphp
                        @endforeach

                        <div class="mt-10 bg-gradient-to-r from-green-50 to-white border border-green-100 rounded-3xl p-6">

                            <p class="text-green-700 font-semibold mb-2">
                                Total Pembayaran
                            </p>

                            <h2 class="text-4xl font-bold text-green-700">
                                Rp {{ number_format($total) }}
                            </h2>

                        </div>

                        <button
                            type="submit"
                            class="w-full mt-10 bg-green-600 hover:bg-green-700 text-white py-5 rounded-2xl text-lg font-semibold shadow-md transition">

                            Checkout Sekarang

                        </button>

                    </form>

                </div>

            </div>

            <!-- SUMMARY -->
            <div>

                <div class="sticky top-24 bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-8">

                    <h2 class="text-3xl font-bold text-gray-800 mb-8">
                        Ringkasan Pesanan
                    </h2>

                    @php
                        $total = 0;
                    @endphp

                    <div class="space-y-5">

                        @foreach($cart->items as $item)

                            @php
                                $subtotal = $item->menu->price * $item->quantity;
                                $total += $subtotal;
                            @endphp

                            <div class="flex items-center gap-4 bg-white rounded-2xl p-4 border border-green-50 hover:shadow-md transition">

                                <img
                                    src="{{ asset('storage/'.$item->menu->image) }}"
                                    class="w-14 h-14 rounded-xl object-cover">

                                <div class="flex-1">
                                    <h3 class="font-bold text-gray-800">
                                        {{ $item->menu->name }}
                                    </h3>

                                    <p class="text-sm text-gray-500">
                                        Qty: {{ $item->quantity }}
                                    </p>
                                </div>

                                <div class="font-bold text-green-700">
                                    Rp {{ number_format($subtotal) }}
                                </div>

                            </div>

                        @endforeach

                    </div>

                    <!-- SUMMARY FOOT -->
                    <div class="mt-8 space-y-3">

                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Item</span>
                            <span class="font-semibold">{{ $cart->items->count() }}</span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-600">Biaya Layanan</span>
                            <span class="text-green-600 font-semibold">Gratis</span>
                        </div>

                        <hr class="my-4">

                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold">Total</span>
                            <span class="text-3xl font-bold text-green-700">
                                Rp {{ number_format($total) }}
                            </span>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection