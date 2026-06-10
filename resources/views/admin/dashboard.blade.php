@extends('layouts.admin')

@section('content')

<div class="mb-8">

    <h1 class="text-4xl font-bold text-green-900">
        Dashboard Admin
    </h1>

    <p class="text-green-700 mt-2">
        Selamat datang di panel administrasi CafeMeet
    </p>

</div>

<!-- Statistik Utama -->
<div class="grid md:grid-cols-4 gap-4">

    <div class="bg-white p-5 rounded-2xl shadow border border-green-100">

        <p class="text-xs uppercase tracking-wider text-gray-500">
            Total Menu
        </p>

        <h2 class="text-3xl font-bold text-green-700 mt-2">
            {{ $totalMenu }}
        </h2>

    </div>

    <div class="bg-white p-5 rounded-2xl shadow border border-green-100">

        <p class="text-xs uppercase tracking-wider text-gray-500">
            Total Order
        </p>

        <h2 class="text-3xl font-bold text-green-700 mt-2">
            {{ $totalOrder }}
        </h2>

    </div>

    <div class="bg-white p-5 rounded-2xl shadow border border-green-100">

        <p class="text-xs uppercase tracking-wider text-gray-500">
            Total Reservasi
        </p>

        <h2 class="text-3xl font-bold text-green-700 mt-2">
            {{ $totalReservasi }}
        </h2>

    </div>

    <div class="bg-white p-5 rounded-2xl shadow border border-green-100">

        <p class="text-xs uppercase tracking-wider text-gray-500">
            Total Feedback
        </p>

        <h2 class="text-3xl font-bold text-green-700 mt-2">
            {{ $totalResponse }}
        </h2>

    </div>

</div>

<!-- Statistik Tambahan -->
<div class="grid md:grid-cols-4 gap-4 mt-4">

    <div class="bg-green-50 p-5 rounded-2xl shadow border border-green-200">

        <p class="text-xs uppercase tracking-wider text-green-700">
            Total Promo
        </p>

        <h2 class="text-3xl font-bold text-green-800 mt-2">
            {{ $totalPromo }}
        </h2>

    </div>

    <div class="bg-green-100 p-5 rounded-2xl shadow border border-green-200">

        <p class="text-xs uppercase tracking-wider text-green-700">
            Total Revenue
        </p>

        <h2 class="text-xl font-bold text-green-900 mt-2">
            Rp {{ number_format($totalRevenue) }}
        </h2>

    </div>

    <div class="bg-yellow-50 p-5 rounded-2xl shadow border border-yellow-200">

        <p class="text-xs uppercase tracking-wider text-yellow-700">
            Pending Order
        </p>

        <h2 class="text-3xl font-bold text-yellow-700 mt-2">
            {{ $pendingOrders }}
        </h2>

    </div>

    <div class="bg-blue-50 p-5 rounded-2xl shadow border border-blue-200">

        <p class="text-xs uppercase tracking-wider text-blue-700">
            Order Lunas
        </p>

        <h2 class="text-3xl font-bold text-blue-700 mt-2">
            {{ $paidOrders }}
        </h2>

    </div>

</div>

<!-- Grafik -->
<div class="grid md:grid-cols-2 gap-6 mt-8">

    <!-- Grafik Penjualan -->
    <div class="bg-white p-6 rounded-3xl shadow border border-green-100">

        <h2 class="text-xl font-semibold text-green-800 mb-4">
            Grafik Penjualan Bulanan
        </h2>

        <div style="height:300px;">
            <canvas id="salesChart"></canvas>
        </div>

    </div>

    <!-- Grafik Pembayaran -->
    <div class="bg-white p-6 rounded-3xl shadow border border-green-100">

        <h2 class="text-xl font-semibold text-green-800 mb-4">
            Statistik Pembayaran
        </h2>

        <div style="height:300px;">
            <canvas id="paymentChart"></canvas>
        </div>

    </div>

</div>

<!-- Order Terbaru -->
<div class="bg-white rounded-3xl shadow-xl mt-8 border border-green-100">

    <div class="p-6 border-b border-green-100">

        <h2 class="text-2xl font-bold text-green-900">
            Order Terbaru
        </h2>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-green-50">

                <tr>

                    <th class="text-left p-4">
                        Invoice
                    </th>

                    <th class="text-left p-4">
                        Customer
                    </th>

                    <th class="text-left p-4">
                        Meja
                    </th>

                    <th class="text-left p-4">
                        Total
                    </th>

                    <th class="text-left p-4">
                        Status
                    </th>

                </tr>

            </thead>

            <tbody>

                @foreach($latestOrders as $order)

                <tr class="border-b hover:bg-green-50 transition">

                    <td class="p-4">
                        {{ $order->invoice_number }}
                    </td>

                    <td class="p-4">
                        {{ $order->customer_name }}
                    </td>

                    <td class="p-4">
                        {{ $order->table_number }}
                    </td>

                    <td class="p-4 font-semibold text-green-700">
                        Rp {{ number_format($order->total_price) }}
                    </td>

                    <td class="p-4">

                        @if($order->payment_status == 'paid')

                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm">
                                Lunas
                            </span>

                        @else

                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm">
                                Belum Bayar
                            </span>

                        @endif

                    </td>

                </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

<!-- ChartJS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const salesData = @json($sales);

const labels = salesData.map(item => 'Bulan ' + item.month);

const totals = salesData.map(item => item.total);

new Chart(document.getElementById('salesChart'), {

    type: 'bar',

    data: {

        labels: labels,

        datasets: [{

            label: 'Penjualan',

            data: totals,

            backgroundColor: '#16a34a',

            borderRadius: 8

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        plugins: {

            legend: {

                display: false

            }

        }

    }

});

new Chart(document.getElementById('paymentChart'), {

    type: 'doughnut',

    data: {

        labels: ['Lunas', 'Belum Bayar'],

        datasets: [{

            data: [

                {{ $paidOrders }},

                {{ $unpaidOrders }}

            ],

            backgroundColor: [

                '#22c55e',

                '#ef4444'

            ]

        }]

    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        cutout: '70%'

    }

});

</script>

@endsection