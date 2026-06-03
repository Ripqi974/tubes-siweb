@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    Customer Orders

</h1>

<table class="w-full bg-white rounded-3xl shadow-xl">

    <thead>

        <tr>

            <th class="p-4">ID</th>

            <th class="p-4">Customer</th>

            <th class="p-4">Table</th>

            <th class="p-4">Total</th>

            <th class="p-4">Payment</th>

            <th class="p-4">Status</th>

            <th class="p-4">Action</th>

        </tr>

    </thead>

    <tbody>

        @foreach($orders as $order)

        <tr class="border-b">

            <td class="p-4">

                #{{ $order->id }}

            </td>

            <td class="p-4">

                {{ $order->customer_name }}

            </td>

            <td class="p-4">

                {{ $order->table_number }}

            </td>

            <td class="p-4">

                Rp {{ number_format($order->total_price) }}

            </td>

            <td class="p-4">

                {{ $order->payment_method }}

            </td>

            <td class="p-4">

                @if($order->status == 'pending')

                    <span class="bg-yellow-100 text-yellow-700 px-3 py-2 rounded">

                        Pending

                    </span>

                @elseif($order->status == 'processing')

                    <span class="bg-blue-100 text-blue-700 px-3 py-2 rounded">

                        Diproses

                    </span>

                @elseif($order->status == 'completed')

                    <span class="bg-green-100 text-green-700 px-3 py-2 rounded">

                        Selesai

                    </span>

                @else

                    <span class="bg-red-100 text-red-700 px-3 py-2 rounded">

                        Dibatalkan

                    </span>

                @endif

            </td>

            <td class="p-4">

                <form
                    action="/admin/orders/{{ $order->id }}/status"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <select
                        name="status"
                        class="border rounded px-3 py-2">

                        <option value="pending">

                            Pending

                        </option>

                        <option value="processing">

                            Diproses

                        </option>

                        <option value="completed">

                            Selesai

                        </option>

                        <option value="cancelled">

                            Dibatalkan

                        </option>

                    </select>

                    <button
                        class="bg-orange-500 text-white px-4 py-2 rounded ml-2">

                        Update

                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

@endsection