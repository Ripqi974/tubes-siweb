@extends('layouts.customer')

@section('content')

<section class="py-24 bg-[#f5fbf7] min-h-screen relative overflow-hidden">

    <!-- BACKGROUND DECOR -->
    <div class="absolute -top-32 -left-32 w-[500px] h-[500px] bg-green-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-green-100/40 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">

        <!-- HEADER -->
        <div class="mb-12">

            <h1 class="text-5xl font-bold text-gray-800 mb-3 tracking-tight">
                🛒 Keranjang Belanja
            </h1>

            <p class="text-gray-600 text-lg">
                Review pesanan Anda sebelum checkout
            </p>

        </div>

        @if($cart && $cart->items->count() > 0)

            @php
                $total = 0;
            @endphp

            <div class="grid lg:grid-cols-3 gap-10">

                <!-- CART ITEMS -->
                <div class="lg:col-span-2 space-y-5">

                    @foreach($cart->items as $item)

                        @php
                            $subtotal = $item->menu->price * $item->quantity;
                            $total += $subtotal;
                        @endphp

                        <div class="group bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm hover:shadow-xl hover:-translate-y-1 transition p-6">

                            <div class="flex items-center justify-between gap-6">

                                <!-- LEFT -->
                                <div class="flex items-center gap-5">

                                    <img
                                        src="{{ asset('storage/' . $item->menu->image) }}"
                                        class="w-24 h-24 object-cover rounded-2xl shadow-md border border-green-100 group-hover:scale-105 transition">

                                    <div>

                                        <h2 class="text-xl font-bold text-gray-800 group-hover:text-green-700 transition">
                                            {{ $item->menu->name }}
                                        </h2>

                                        <p class="text-gray-500 mt-1">
                                            Jumlah: <span class="font-semibold text-gray-700">{{ $item->quantity }}</span>
                                        </p>

                                        <p class="text-green-700 font-semibold mt-2">
                                            Rp {{ number_format($item->menu->price) }}
                                        </p>

                                    </div>

                                </div>

                                <!-- RIGHT -->
                                <div class="text-right">

                                    <h3 class="text-2xl font-bold text-green-700 mb-4">
                                        Rp {{ number_format($subtotal) }}
                                    </h3>

                                    <form action="/cart/remove/{{ $item->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-2xl shadow-sm transition">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <!-- SUMMARY -->
                <div>

                    <div class="sticky top-24 bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-8 hover:shadow-xl transition">

                        <h2 class="text-3xl font-bold text-gray-800 mb-8">
                            Ringkasan Pesanan
                        </h2>

                        <div class="space-y-5">

                            <div class="flex justify-between">
                                <span class="text-gray-600">Total Item</span>
                                <span class="font-semibold">{{ $cart->items->count() }}</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-600">Biaya Layanan</span>
                                <span class="font-semibold text-green-600">Gratis</span>
                            </div>

                            <div class="border-t pt-5 flex justify-between items-center">
                                <span class="text-lg font-bold">Total</span>
                                <span class="text-3xl font-bold text-green-700">
                                    Rp {{ number_format($total) }}
                                </span>
                            </div>

                        </div>

                        <a
                            href="/checkout"
                            class="block text-center mt-8 bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl text-lg font-semibold shadow-md transition">

                            Checkout Sekarang

                        </a>

                    </div>

                </div>

            </div>

        @else

            <!-- EMPTY STATE -->
            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-20 text-center">

                <div class="text-7xl mb-6">🛒</div>

                <h2 class="text-3xl font-bold text-gray-700 mb-4">
                    Keranjang Masih Kosong
                </h2>

                <p class="text-gray-500 mb-10 text-lg">
                    Yuk pilih menu favorit Anda terlebih dahulu.
                </p>

                <a
                    href="/menu"
                    class="bg-green-600 hover:bg-green-700 text-white px-10 py-4 rounded-2xl font-semibold shadow-md transition">

                    Lihat Menu

                </a>

            </div>

        @endif

    </div>

</section>

@endsection