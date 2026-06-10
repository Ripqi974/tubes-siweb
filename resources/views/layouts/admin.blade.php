<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CafeMeet</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-72 bg-gray-900 text-white flex flex-col">

        <!-- BRAND -->
        <div class="p-10 border-b border-gray-800">
            <h2 class="text-4xl font-extrabold text-green-500">
                CafeMeet
            </h2>
            <p class="text-gray-400 text-base mt-2">
                Admin Panel
            </p>
        </div>

        <!-- NAVIGATION -->
        <nav class="flex-1 p-6 space-y-3 text-lg">

            <a href="/admin/dashboard"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Dashboard
            </a>

            <a href="/admin/menu"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Menu
            </a>

            <a href="/admin/orders"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Orders
            </a>

            <a href="/admin/reservasi"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Reservasi
            </a>

            <a href="/admin/response"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Response
            </a>

            <a href="/admin/promo"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Promo
            </a>

            <a href="/admin/about"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                About Us
            </a>

            <a href="/admin/store"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Store
            </a>

            <a href="/admin/table"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                QR Table
            </a>

            <a href="/admin/users"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                User Management
            </a>

            <a href="{{ route('admin.reports') }}"
               class="block px-5 py-4 rounded-xl hover:bg-gray-800 transition">
                Reports
            </a>

        </nav>

        <!-- LOGOUT -->
        <div class="p-6 border-t border-gray-800">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full py-4 rounded-xl bg-red-500 hover:bg-red-600 transition text-lg font-semibold">
                    Logout
                </button>

            </form>

        </div>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-10">
        @yield('content')
    </main>

</div>

</body>
</html>