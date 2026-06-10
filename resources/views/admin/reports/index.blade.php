@extends('layouts.admin')

@section('content')

<div class="space-y-8">

```
<!-- Header -->
<div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-5xl font-bold text-gray-800">
            Sales Report
        </h1>

        <p class="text-gray-500 mt-3">
            Laporan transaksi dan penjualan CafeMeet
        </p>

    </div>

    <div class="flex gap-3">

        <a href="/admin/reports/excel"
            class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-2xl font-semibold transition">

            Export Excel

        </a>

    </div>

</div>

<!-- Summary -->
<div class="grid md:grid-cols-3 gap-6">

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-green-100">

        <p class="text-gray-500 text-sm">
            Total Orders
        </p>

        <h2 class="text-4xl font-bold text-green-700 mt-3">
            {{ $orders->count() }}
        </h2>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-green-100">

        <p class="text-gray-500 text-sm">
            Total Revenue
        </p>

        <h2 class="text-4xl font-bold text-green-700 mt-3">

            Rp {{ number_format($orders->sum('total_price')) }}

        </h2>

    </div>

    <div class="bg-white p-6 rounded-3xl shadow-sm border border-green-100">

        <p class="text-gray-500 text-sm">
            Paid Orders
        </p>

        <h2 class="text-4xl font-bold text-green-700 mt-3">

            {{ $orders->where('payment_status','paid')->count() }}

        </h2>

    </div>

</div>

<!-- Report Table -->
<div class="bg-white rounded-3xl shadow-sm overflow-hidden border border-gray-100">

    <div class="p-6 border-b bg-green-50">

        <h2 class="text-2xl font-bold text-gray-800">

            Transaction History

        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="bg-gray-50">

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Invoice
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Customer
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Table
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Payment
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Status
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Total
                    </th>

                    <th class="text-left px-6 py-4 font-semibold text-gray-600">
                        Date
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($orders as $order)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="px-6 py-5 font-semibold text-gray-800">

                        {{ $order->invoice_number }}

                    </td>

                    <td class="px-6 py-5">

                        {{ $order->customer_name }}

                    </td>

                    <td class="px-6 py-5">

                        {{ $order->table_number }}

                    </td>

                    <td class="px-6 py-5">

                        {{ $order->payment_method }}

                    </td>

                    <td class="px-6 py-5">

                        @if($order->payment_status == 'paid')

                            <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm">

                                Paid

                            </span>

                        @else

                            <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm">

                                Pending

                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-5 font-bold text-green-700">

                        Rp {{ number_format($order->total_price) }}

                    </td>

                    <td class="px-6 py-5 text-gray-500">

                        {{ $order->created_at->format('d M Y') }}

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="7" class="text-center py-16">

                        <div class="flex flex-col items-center">

                            <div class="text-6xl mb-4">
                                📊
                            </div>

                            <h3 class="text-xl font-semibold text-gray-700">
                                No Report Data
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Belum ada transaksi yang tercatat.
                            </p>

                        </div>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>
```

</div>

@endsection
