<!DOCTYPE html>
<html>

<head>

<style>

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid black;
    padding:8px;
}

</style>

</head>

<body>

<h1>Laporan Penjualan CafeMeet</h1>

<table>

<thead>

<tr>

<th>ID</th>
<th>Customer</th>
<th>Meja</th>
<th>Total</th>
<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($orders as $order)

<tr>

<td>{{ $order->id }}</td>

<td>{{ $order->customer_name }}</td>

<td>{{ $order->table_number }}</td>

<td>Rp {{ number_format($order->total_price) }}</td>

<td>{{ $order->status }}</td>

</tr>

@endforeach

</tbody>

</table>

<h2>

Total Revenue :

Rp {{ number_format($totalRevenue) }}

</h2>

</body>

</html>