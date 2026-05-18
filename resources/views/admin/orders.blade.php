@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-gray-800 mb-3">
            Customer Orders
        </h1>

        <p class="text-gray-600">
            Semua order customer CafeMeet
        </p>

    </div>

</div>

<!-- Orders Table -->
<div class="bg-white rounded-3xl shadow-xl p-10 overflow-x-auto">

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-4">Order ID</th>
                <th class="text-left py-4">Customer</th>
                <th class="text-left py-4">Table</th>
                <th class="text-left py-4">Menu</th>
                <th class="text-left py-4">Total</th>
                <th class="text-left py-4">Status</th>
                <th class="text-left py-4">Action</th>

            </tr>

        </thead>

        <tbody>

            <!-- Order 1 -->
            <tr class="border-b">

                <td class="py-5 font-semibold">
                    #ORD001
                </td>

                <td>
                    Sandy
                </td>

                <td>
                    A01
                </td>

                <td>
                    Cappuccino, Burger
                </td>

                <td>
                    Rp 75.000
                </td>

                <td>

                    <span class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm">

                        Pending

                    </span>

                </td>

                <td class="space-x-3">

                    <button
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">

                        Complete

                    </button>

                    <button
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                        Cancel

                    </button>

                </td>

            </tr>

            <!-- Order 2 -->
            <tr class="border-b">

                <td class="py-5 font-semibold">
                    #ORD002
                </td>

                <td>
                    Dwi
                </td>

                <td>
                    B02
                </td>

                <td>
                    Pizza, Matcha Latte
                </td>

                <td>
                    Rp 90.000
                </td>

                <td>

                    <span class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm">

                        Completed

                    </span>

                </td>

                <td class="space-x-3">

                    <button
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">

                        Detail

                    </button>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection