@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold text-gray-800 mb-10">

    Order Detail

</h1>

<div class="grid md:grid-cols-2 gap-10">

    <!-- Order Info -->
    <div class="bg-white p-10 rounded-3xl shadow-xl">

        <h2 class="text-3xl font-bold mb-8">

            Customer Information

        </h2>

        <div class="space-y-5 text-lg">

            <p>
                <strong>Name:</strong>
                {{ $order->customer_name }}
            </p>

            <p>
                <strong>Phone:</strong>
                {{ $order->phone }}
            </p>

            <p>
                <strong>Table:</strong>
                {{ $order->table_number }}
            </p>

            <p>
                <strong>Payment:</strong>
                {{ $order->payment_method }}
            </p>

            <p>
                <strong>Status:</strong>
                {{ $order->status }}
            </p>

        </div>

        <form action="/admin/orders/{{ $order->id }}"
            method="POST"
            class="mt-10">

            @csrf
            @method('PUT')

            <select name="status"
                class="w-full border rounded-xl px-5 py-4 mb-6">

                <option value="pending">
                    Pending
                </option>

                <option value="process">
                    Process
                </option>

                <option value="completed">
                    Completed
                </option>

            </select>

            <button
                class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl">

                Update Status

            </button>

        </form>

    </div>

    <!-- Order Items -->
    <div class="bg-white p-10 rounded-3xl shadow-xl">

        <h2 class="text-3xl font-bold mb-8">

            Ordered Items

        </h2>

        @foreach($order->orderItems as $item)

        <div class="flex justify-between border-b py-5">

            <div>

                <h3 class="text-xl font-bold">

                    {{ $item->menu->name }}

                </h3>

                <p class="text-gray-500">

                    Qty: {{ $item->quantity }}

                </p>

            </div>

            <h3 class="text-orange-500 font-bold">

                Rp {{ number_format($item->price) }}

            </h3>

        </div>

        @endforeach

        <div class="mt-10 text-right">

            <h2 class="text-4xl font-bold">

                Total:
                Rp {{ number_format($order->total_price) }}

            </h2>

        </div>

    </div>

</div>

@endsection