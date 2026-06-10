@extends('layouts.customer')

@section('content')

<section class="py-24 bg-[#f5fbf7] min-h-screen relative overflow-hidden">

    <!-- BACKGROUND -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-green-100/40 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10 max-w-5xl">

        <!-- HEADER -->
        <div class="mb-10 text-center">

            <h1 class="text-5xl font-bold text-gray-800 mb-3">
                Invoice
            </h1>

            <p class="text-gray-600">
                Detail pesanan Anda
            </p>

        </div>

        <!-- INVOICE CARD -->
        <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-10">

            <!-- CUSTOMER INFO -->
            <div class="grid md:grid-cols-2 gap-6 mb-10">

                <div class="space-y-3 text-gray-700">

                    <p><span class="font-semibold">Customer:</span> {{ $order->customer_name }}</p>
                    <p><span class="font-semibold">Phone:</span> {{ $order->phone }}</p>
                    <p><span class="font-semibold">Table:</span> {{ $order->table_number }}</p>

                </div>

                <div class="space-y-3 text-gray-700 md:text-right">

                    <p><span class="font-semibold">Payment:</span> {{ $order->payment_method }}</p>

                    <p>
                        <span class="font-semibold">Status:</span>

                        <span class="inline-block ml-2 px-4 py-1 rounded-full text-sm font-semibold
                            @if($order->status == 'paid') bg-green-100 text-green-700
                            @elseif($order->status == 'pending') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">

                            {{ ucfirst($order->status) }}

                        </span>
                    </p>

                </div>

            </div>

            <!-- DIVIDER -->
            <div class="border-t border-green-100 mb-8"></div>

            <!-- ITEMS -->
            <div class="space-y-4">

                @foreach($order->items as $item)

                    <div class="flex justify-between items-center bg-white border border-green-50 rounded-2xl p-5 hover:shadow-md transition">

                        <div>

                            <h3 class="font-bold text-gray-800">
                                {{ $item->menu->name }}
                            </h3>

                            <p class="text-sm text-gray-500">
                                Qty: {{ $item->quantity }} × Rp {{ number_format($item->price) }}
                            </p>

                        </div>

                        <div class="font-bold text-green-700 text-lg">

                            Rp {{ number_format($item->price * $item->quantity) }}

                        </div>

                    </div>

                @endforeach

            </div>

            <!-- TOTAL -->
            <div class="mt-10 bg-gradient-to-r from-green-50 to-white border border-green-100 rounded-3xl p-8 flex justify-between items-center">

                <span class="text-xl font-bold text-gray-700">
                    Total Pembayaran
                </span>

                <span class="text-4xl font-bold text-green-700">
                    Rp {{ number_format($order->total_price) }}
                </span>

            </div>

        </div>

    </div>

</section>

@endsection