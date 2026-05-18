<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-72 bg-gray-900 text-white p-8">

            <h2 class="text-4xl font-bold text-orange-500 mb-12">
                CafeMeet
            </h2>

            <nav class="space-y-4">

                <a href="/admin/dashboard"
                    class="block py-3 px-5 rounded-xl bg-orange-500 text-white font-semibold">

                    Dashboard

                </a>

                <a href="/admin/menu"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Manage Menu

                </a>

                <a href="/admin/orders"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Customer Orders

                </a>

                <a href="/admin/promo"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Manage Promo

                </a>

                <a href="/admin/response"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Customer Response

                </a>

            </nav>

        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">

            @yield('content')

        </main>

    </div>

</body>

</html>