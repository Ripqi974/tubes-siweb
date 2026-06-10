@extends('layouts.admin')

@section('content')

<div class="mb-10">

    <h1 class="text-5xl font-bold text-green-900">
        Detail Pesanan
    </h1>

    <p class="text-green-700 mt-2">
        Informasi lengkap pesanan pelanggan
    </p>

</div>

<div class="grid lg:grid-cols-2 gap-8">

    <!-- Customer Information -->
    <div class="bg-white border border-green-100 p-8 rounded-3xl shadow-lg">

        <div class="flex items-center gap-3 mb-8">

            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">

                <span class="text-green-700 text-xl">👤</span>

            </div>

            <h2 class="text-2xl font-bold text-green-900">
                Informasi Pelanggan
            </h2>

        </div>

        <div class="space-y-5">

            <div class="flex justify-between border-b border-green-50 pb-3">
                <span class="font-semibold text-gray-600">
                    Nama
                </span>

                <span class="font-bold text-green-900">
                    {{ $order->customer_name }}
                </span>
            </div>

            <div class="flex justify-between border-b border-green-50 pb-3">
                <span class="font-semibold text-gray-600">
                    Nomor HP
                </span>

                <span class="text-gray-800">
                    {{ $order->phone }}
                </span>
            </div>

            <div class="flex justify-between border-b border-green-50 pb-3">
                <span class="font-semibold text-gray-600">
                    Nomor Meja
                </span>

                <span class="font-bold text-green-700">
                    {{ $order->table_number }}
                </span>
            </div>

            <div class="flex justify-between border-b border-green-50 pb-3">
                <span class="font-semibold text-gray-600">
                    Metode Pembayaran
                </span>

                <span class="text-gray-800">
                    {{ $order->payment_method }}
                </span>
            </div>

            <div class="flex justify-between pb-3">
                <span class="font-semibold text-gray-600">
                    Status Pesanan
                </span>

                @if($order->status == 'pending')

                    <span class="bg-yellow-100 text-yellow-700 px-4 py-1 rounded-full text-sm font-semibold">
                        Pending
                    </span>

                @elseif($order->status == 'processing')

                    <span class="bg-blue-100 text-blue-700 px-4 py-1 rounded-full text-sm font-semibold">
                        Diproses
                    </span>

                @elseif($order->status == 'completed')

                    <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-semibold">
                        Selesai
                    </span>

                @else

                    <span class="bg-red-100 text-red-700 px-4 py-1 rounded-full text-sm font-semibold">
                        Dibatalkan
                    </span>

                @endif

            </div>

        </div>

        <!-- Update Status -->
        <div class="mt-10">

            <h3 class="text-xl font-bold text-green-900 mb-5">
                Update Status
            </h3>

            <form action="/admin/orders/{{ $order->id }}"
                method="POST">

                @csrf
                @method('PUT')

                <select
                    name="status"
                    class="w-full border border-green-200 rounded-2xl px-5 py-4 mb-5 focus:ring-2 focus:ring-green-400 focus:outline-none">

                    <option value="pending"
                        {{ $order->status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="processing"
                        {{ $order->status == 'processing' ? 'selected' : '' }}>
                        Diproses
                    </option>

                    <option value="completed"
                        {{ $order->status == 'completed' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="cancelled"
                        {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>

                </select>

                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl font-semibold transition">

                    Simpan Perubahan

                </button>

            </form>

        </div>

    </div>

    <!-- Order Items -->
    <div class="bg-white border border-green-100 p-8 rounded-3xl shadow-lg">

        <div class="flex items-center gap-3 mb-8">

            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">

                <span class="text-green-700 text-xl">☕</span>

            </div>

            <h2 class="text-2xl font-bold text-green-900">
                Daftar Pesanan
            </h2>

        </div>

        @foreach($order->orderItems as $item)

        <div class="flex justify-between items-center py-5 border-b border-green-50">

            <div>

                <h3 class="text-lg font-bold text-gray-800">

                    {{ $item->menu->name }}

                </h3>

                <p class="text-green-600 mt-1">

                    Qty : {{ $item->quantity }}

                </p>

            </div>

            <div class="text-right">

                <p class="font-bold text-green-700 text-lg">

                    Rp {{ number_format($item->price) }}

                </p>

            </div>

        </div>

        @endforeach

        <!-- Total -->
        <div class="mt-8 bg-green-50 rounded-2xl p-6">

            <div class="flex justify-between items-center">

                <span class="text-2xl font-bold text-green-900">
                    Total Pembayaran
                </span>

                <span class="text-3xl font-bold text-green-700">

                    Rp {{ number_format($order->total_price) }}

                </span>

            </div>

        </div>

    </div>

</div>

@endsection