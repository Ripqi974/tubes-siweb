@extends('layouts.admin')

@section('content')

<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-green-900 mb-3">
            Customer Orders
        </h1>

        <p class="text-green-700">
            Kelola pesanan pelanggan cafe
        </p>

    </div>

</div>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-800 p-4 rounded-2xl mb-6 shadow">

    {{ session('success') }}

</div>

@endif

<div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-green-100">

    <div class="bg-gradient-to-r from-green-600 to-emerald-500 px-8 py-6">

        <h2 class="text-2xl font-bold text-white">
            Data Customer Orders
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-green-50 text-green-900">

                    <th class="p-4 text-left">ID</th>

                    <th class="p-4 text-left">Invoice</th>

                    <th class="p-4 text-left">Customer</th>

                    <th class="p-4 text-left">Email</th>

                    <th class="p-4 text-left">Table</th>

                    <th class="p-4 text-left">Total</th>

                    <th class="p-4 text-left">Payment</th>

                    <th class="p-4 text-left">Payment Status</th>

                    <th class="p-4 text-left">Order Status</th>

                    <th class="p-4 text-left">Action</th>

                </tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="p-4 font-semibold text-green-800">

                        #{{ $order->id }}

                    </td>

                    <td class="p-4 font-medium">

                        {{ $order->invoice_number }}

                    </td>

                    <td class="p-4">

                        {{ $order->customer_name }}

                    </td>

                    <td class="p-4 text-gray-600">

                        {{ $order->customer_email }}

                    </td>

                    <td class="p-4">

                        Meja {{ $order->table_number }}

                    </td>

                    <td class="p-4 font-bold text-green-700">

                        Rp {{ number_format($order->total_price) }}

                    </td>

                    <td class="p-4">

                        {{ $order->payment_method }}

                    </td>

                    <td class="p-4">

                        @if($order->payment_status == 'paid')

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                ✓ Lunas

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

                                ⏳ Pending

                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        @if($order->status == 'pending')

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Pending

                            </span>

                        @elseif($order->status == 'processing')

                            <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Diproses

                            </span>

                        @elseif($order->status == 'completed')

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Selesai

                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                                Dibatalkan

                            </span>

                        @endif

                    </td>

                    <td class="p-4">

                        <form
                            action="/admin/orders/{{ $order->id }}/status"
                            method="POST"
                            class="flex items-center gap-2">

                            @csrf
                            @method('PUT')

                            <select
                                name="status"
                                class="border border-green-200 rounded-xl px-3 py-2 focus:ring-2 focus:ring-green-400 focus:outline-none">

                                <option
                                    value="pending"
                                    {{ $order->status == 'pending' ? 'selected' : '' }}>

                                    Pending

                                </option>

                                <option
                                    value="processing"
                                    {{ $order->status == 'processing' ? 'selected' : '' }}>

                                    Diproses

                                </option>

                                <option
                                    value="completed"
                                    {{ $order->status == 'completed' ? 'selected' : '' }}>

                                    Selesai

                                </option>

                                <option
                                    value="cancelled"
                                    {{ $order->status == 'cancelled' ? 'selected' : '' }}>

                                    Dibatalkan

                                </option>

                            </select>

                            <button
                                type="submit"
                                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-xl transition shadow">

                                Update

                            </button>

                        </form>

                    </td>

                </tr>

                @empty

                <tr>

                    <td
                        colspan="10"
                        class="text-center p-10 text-gray-500">

                        Belum ada data pesanan.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection