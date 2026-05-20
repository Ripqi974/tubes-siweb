<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riau 20 Meet & Eat</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-black text-white">

    <nav class="flex justify-between items-center p-6 border-b border-gray-700">
        <h1 class="text-2xl font-bold">
            Riau 20
        </h1>

        <ul class="flex gap-6">
            <li>
                <a href="/">Home</a>
            </li>

            <li>
                <a href="/menus">Menu</a>
            </li>

            <li>
                <a href="/promos">Promo</a>
            </li>

            <li>
                <a href="/locations">Location</a>
            </li>
        </ul>
    </nav>

    <div class="container mx-auto px-6 py-8">
        @yield('content')
    </div>

</body>
</html>