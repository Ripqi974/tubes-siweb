<!DOCTYPE html>
<html>

<head>

    <title>Invoice</title>

    <style>

        body{
            font-family:sans-serif;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th,td{
            border:1px solid black;
            padding:10px;
        }

    </style>

</head>

<body>

<h1>

    CAFE MEET INVOICE

</h1>

<hr>

<p>

    Order ID :
    {{ $order->id }}

</p>

<p>

    Customer :
    {{ $order->customer_name }}

</p>

<p>

    Phone :
    {{ $order->phone }}

</p>

<p>

    Table :
    {{ $order->table_number }}

</p>

<p>

    Payment :
    {{ $order->payment_method }}

</p>

<hr>

<table>

    <thead>

        <tr>

            <th>Menu</th>

            <th>Qty</th>

            <th>Price</th>

            <th>Total</th>

        </tr>

    </thead>

    <tbody>

        @foreach($order->items as $item)

        <tr>

            <td>

                {{ $item->menu->name }}

            </td>

            <td>

                {{ $item->quantity }}

            </td>

            <td>

                Rp {{ number_format($item->price) }}

            </td>

            <td>

                Rp {{ number_format(
                    $item->price * $item->quantity
                ) }}

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

<h2>

    Total :
    Rp {{ number_format($order->total_price) }}

</h2>

</body>

</html>