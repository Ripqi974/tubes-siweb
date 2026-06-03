<!DOCTYPE html>
<html>

<head>

    <title>Menu CafeMeet</title>

    <style>

        body{
            font-family: sans-serif;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        th,td{
            border:1px solid black;
            padding:10px;
        }

        h1{
            text-align:center;
        }

    </style>

</head>

<body>

<h1>

    MENU CAFEMEET

</h1>

<table>

    <thead>

        <tr>

            <th>No</th>

            <th>Nama Menu</th>

            <th>Kategori</th>

            <th>Harga</th>

        </tr>

    </thead>

    <tbody>

        @foreach($menus as $menu)

        <tr>

            <td>

                {{ $loop->iteration }}

            </td>

            <td>

                {{ $menu->name }}

            </td>

            <td>

                {{ $menu->category->name }}

            </td>

            <td>

                Rp {{ number_format($menu->price) }}

            </td>

        </tr>

        @endforeach

    </tbody>

</table>

</body>

</html>