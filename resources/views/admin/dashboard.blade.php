@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    Dashboard Admin

</h1>

<!-- Statistik -->
<div class="grid md:grid-cols-3 gap-8">

    <!-- Menu -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Menu
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalMenu }}
        </p>

    </div>

    <!-- Order -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Order
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalOrder }}
        </p>

    </div>

    <!-- Reservasi -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Reservasi
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalReservasi }}
        </p>

    </div>

    <!-- Response -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Response
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalResponse }}
        </p>

    </div>

    <!-- Promo -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Promo
        </h2>

        <p class="text-5xl font-bold mt-4">
            {{ $totalPromo }}
        </p>

    </div>

    <!-- Revenue -->
    <div class="bg-white p-8 rounded-3xl shadow">

        <h2 class="text-gray-500 text-lg">
            Total Revenue
        </h2>

        <p class="text-4xl font-bold mt-4 text-green-600">

            Rp {{ number_format($totalRevenue) }}

        </p>

    </div>
    
    <div class="bg-red-50 p-8 rounded-3xl shadow">

    <h2 class="text-red-500 text-lg">

        Pending Order

    </h2>

    <p class="text-5xl font-bold mt-4 text-red-600">

        {{ $pendingOrders }}

    </p>

</div>

</div>

<!-- Grafik Penjualan -->
<div class="bg-white p-8 rounded-3xl shadow-xl mt-10">

    <h2 class="text-3xl font-bold mb-8">

        Grafik Penjualan Bulanan

    </h2>

    <canvas id="salesChart"></canvas>

</div>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const salesData = @json($sales);

const labels = salesData.map(item => {

    return 'Bulan ' + item.month;

});

const totals = salesData.map(item => {

    return item.total;

});

new Chart(

    document.getElementById('salesChart'),

    {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Total Penjualan',

                data: totals,

                borderWidth: 1

            }]
        },

        options: {

            responsive: true,

            scales: {

                y: {

                    beginAtZero: true

                }
            }
        }
    }
);

</script>

@endsection