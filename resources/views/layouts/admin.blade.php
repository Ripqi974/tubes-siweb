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

                <!-- Dashboard -->
                <a href="/admin/dashboard"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Dashboard

                </a>

                <!-- Menu -->
                <a href="/admin/menu"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Menu

                </a>

                <!-- Orders -->
                <a href="/admin/orders"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Orders

                </a>

                <!-- Reservasi -->
                <a href="/admin/reservasi"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Reservasi

                </a>

                <!-- Response -->
                <a href="/admin/response"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Response

                </a>

                <!-- Promo -->
                <a href="/admin/promo"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Promo

                </a>

                <!-- About Us -->
                <a href="/admin/about"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    About Us

                </a>

                <!-- Store -->
                <a href="/admin/store"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Store

                </a>

                <!-- QR Table -->
                <a href="/admin/table"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    QR Table

                </a>

                <!-- Report -->
                <a href="/admin/report/pdf"
                    class="block py-3 px-5 rounded-xl hover:bg-gray-800 transition">

                    Download Report

                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button
                        type="submit"
                        class="w-full text-left py-3 px-5 rounded-xl bg-red-500 hover:bg-red-600 transition">

                        Logout

                    </button>

                </form>

            </nav>

        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-10">

            @yield('content')

        </main>

    </div>

</body>

</html>