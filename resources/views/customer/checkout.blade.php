@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-20">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-5xl font-bold mb-4">
            Checkout
        </h1>

        <p class="text-xl">
            Selesaikan pembayaran pesanan Anda
        </p>

    </div>

</section>

<!-- Checkout Form -->
<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-10">

            <!-- Left -->
            <div class="bg-white rounded-2xl shadow-lg p-10">

                <h2 class="text-3xl font-bold text-gray-800 mb-8">

                    Customer Information

                </h2>

                <form class="space-y-6">

                    <!-- Name -->
                    <div>

                        <label class="block mb-2 font-semibold text-gray-700">
                            Full Name
                        </label>

                        <input type="text"
                            class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            placeholder="Enter your name">

                    </div>

                    <!-- Phone -->
                    <div>

                        <label class="block mb-2 font-semibold text-gray-700">
                            Phone Number
                        </label>

                        <input type="text"
                            class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            placeholder="Enter phone number">

                    </div>

                    <!-- Table Number -->
                    <div>

                        <label class="block mb-2 font-semibold text-gray-700">
                            Table Number
                        </label>

                        <input type="text"
                            class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            placeholder="Scan / Input table number">

                    </div>

                    <!-- Payment -->
                    <div>

                        <label class="block mb-2 font-semibold text-gray-700">
                            Payment Method
                        </label>

                        <select
                            class="w-full border border-gray-300 rounded-lg px-5 py-3 focus:outline-none focus:ring-2 focus:ring-orange-500">

                            <option>Cash</option>
                            <option>QRIS</option>
                            <option>Debit Card</option>

                        </select>

                    </div>

                </form>

            </div>

            <!-- Right -->
            <div class="bg-white rounded-2xl shadow-lg p-10">

                <h2 class="text-3xl font-bold text-gray-800 mb-8">

                    Order Summary

                </h2>

                <div class="space-y-6">

                    <!-- Item -->
                    <div class="flex justify-between">

                        <div>

                            <h3 class="font-bold text-lg">
                                Cappuccino
                            </h3>

                            <p class="text-gray-500">
                                Qty : 1
                            </p>

                        </div>

                        <span class="font-bold">
                            Rp 25.000
                        </span>

                    </div>

                    <!-- Item -->
                    <div class="flex justify-between">

                        <div>

                            <h3 class="font-bold text-lg">
                                Beef Burger
                            </h3>

                            <p class="text-gray-500">
                                Qty : 2
                            </p>

                        </div>

                        <span class="font-bold">
                            Rp 70.000
                        </span>

                    </div>

                    <hr>

                    <!-- Total -->
                    <div class="flex justify-between text-2xl font-bold">

                        <span>
                            Total
                        </span>

                        <span class="text-orange-500">
                            Rp 100.000
                        </span>

                    </div>

                    <!-- Button -->
                    <button
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-lg font-semibold transition">

                        Pay Now

                    </button>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection