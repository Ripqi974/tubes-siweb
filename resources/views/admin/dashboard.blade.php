@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="mb-10">

    <h1 class="text-5xl font-bold text-gray-800 mb-4">

        Admin Dashboard

    </h1>

    <p class="text-gray-600 text-lg">

        Selamat datang di dashboard admin CafeMeet

    </p>

</div>

<!-- Statistic Cards -->
<div class="grid md:grid-cols-4 gap-8 mb-12">

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h2 class="text-gray-500 text-lg mb-4">
            Total Menu
        </h2>

        <h1 class="text-5xl font-bold text-orange-500">
            25
        </h1>

    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h2 class="text-gray-500 text-lg mb-4">
            Total Orders
        </h2>

        <h1 class="text-5xl font-bold text-orange-500">
            120
        </h1>

    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h2 class="text-gray-500 text-lg mb-4">
            Promo Active
        </h2>

        <h1 class="text-5xl font-bold text-orange-500">
            8
        </h1>

    </div>

    <!-- Card -->
    <div class="bg-white rounded-3xl shadow-xl p-8">

        <h2 class="text-gray-500 text-lg mb-4">
            Customer Feedback
        </h2>

        <h1 class="text-5xl font-bold text-orange-500">
            58
        </h1>

    </div>

</div>

<!-- Recent Orders -->
<div class="bg-white rounded-3xl shadow-xl p-10">

    <div class="flex justify-between items-center mb-8">

        <h2 class="text-3xl font-bold text-gray-800">
            Recent Orders
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead>

                <tr class="border-b">

                    <th class="text-left py-4">Customer</th>
                    <th class="text-left py-4">Menu</th>
                    <th class="text-left py-4">Total</th>
                    <th class="text-left py-4">Status</th>

                </tr>

            </thead>

            <tbody>

                <tr class="border-b">

                    <td class="py-5">
                        Sandy
                    </td>

                    <td>
                        Cappuccino
                    </td>

                    <td>
                        Rp 25.000
                    </td>

                    <td>

                        <span class="bg-green-500 text-white px-4 py-2 rounded-lg text-sm">

                            Completed

                        </span>

                    </td>

                </tr>

                <tr class="border-b">

                    <td class="py-5">
                        Dwi
                    </td>

                    <td>
                        Burger
                    </td>

                    <td>
                        Rp 50.000
                    </td>

                    <td>

                        <span class="bg-yellow-500 text-white px-4 py-2 rounded-lg text-sm">

                            Pending

                        </span>

                    </td>

                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection