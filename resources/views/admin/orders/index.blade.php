@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold text-gray-800 mb-10">

    Customer Orders

</h1>

<div class="bg-white rounded-3xl shadow-xl p-10 overflow-x-auto">

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-4">Customer</th>
                <th class="text-left py-4">Phone</th>
                <th class="text-left py-4">Table</th>
                <th class="text-left py-4">Payment</th>
                <th class="text-left py-4">Total</th>
                <th class="text-left py-4">Status</th>
                <th class="text-left py-4">Action</th>

            </tr>

        </thead>

        <tbody>

            @foreach($orders as $order)

            <tr class="border-b">

                <td class="py-5">
                    {{ $order->customer_name }}
                </td>

                <td>
                    {{ $order->phone }}
                </td>

                <td>
                    {{ $order->table_number }}
                </td>

                <td>
                    {{ $order->payment_method }}
                </td>

                <td>
                    Rp {{ number_format($order->total_price) }}
                </td>

                <td>

                    <span class="bg-orange-500 text-white px-4 py-2 rounded-lg">

                        {{ $order->status }}

                    </span>

                </td>

                <td>

                    <a href="/admin/orders/{{ $order->id }}"
                        class="bg-blue-500 text-white px-5 py-2 rounded-lg">

                        Detail

                    </a>

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection