@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="bg-white p-10 rounded-3xl shadow-xl">

            <h1 class="text-5xl font-bold mb-10">

                Invoice

            </h1>

            <div class="mb-10">

                <h2 class="text-xl">
                    Customer :
                    <strong>{{ $order->customer_name }}</strong>
                </h2>

                <h2 class="text-xl">
                    Phone :
                    <strong>{{ $order->phone }}</strong>
                </h2>

                <h2 class="text-xl">
                    Table :
                    <strong>{{ $order->table_number }}</strong>
                </h2>

                <h2 class="text-xl">
                    Payment :
                    <strong>{{ $order->payment_method }}</strong>
                </h2>

                <h2 class="text-xl">
                    Status :
                    <strong>{{ ucfirst($order->status) }}</strong>
                </h2>

            </div>

            <table class="w-full">

                <thead>

                    <tr class="border-b">

                        <th class="text-left py-4">
                            Menu
                        </th>

                        <th class="text-left py-4">
                            Qty
                        </th>

                        <th class="text-left py-4">
                            Price
                        </th>

                        <th class="text-left py-4">
                            Total
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($order->items as $item)

                    <tr class="border-b">

                        <td class="py-4">
                            {{ $item->menu->name }}
                        </td>

                        <td>
                            {{ $item->quantity }}
                        </td>

                        <td>
                            Rp {{ number_format($item->price) }}
                        </td>

                        <td>
                            Rp {{ number_format($item->price * $item->quantity) }}
                        </td>

                    </tr>

                    @endforeach

                </tbody>

            </table>

            <div class="mt-10 text-right">

                <h2 class="text-4xl font-bold text-orange-500">

                    Rp {{ number_format($order->total_price) }}

                </h2>

            </div>

        </div>

    </div>

</section>

@endsection