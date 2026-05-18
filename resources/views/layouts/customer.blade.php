<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cafe Company Profile</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed top-0 left-0 w-full z-50">

        <div class="container mx-auto px-6 py-4 flex items-center justify-between">

            <!-- Logo -->
            <div class="text-3xl font-bold text-orange-600">
                CafeMeet
            </div>

            <!-- Menu -->
            <ul class="hidden md:flex items-center gap-8 text-gray-700 font-medium">

                <li>
                    <a href="/home" class="hover:text-orange-500 transition">
                        Home
                    </a>
                </li>

                <li>
                    <a href="/menu" class="hover:text-orange-500 transition">
                        Menu
                    </a>
                </li>

                <li>
                    <a href="/reservasi" class="hover:text-orange-500 transition">
                        Reservasi
                    </a>
                </li>

                <li>
                    <a href="/response" class="hover:text-orange-500 transition">
                        Response
                    </a>
                </li>

                <li>
                    <a href="/promo" class="hover:text-orange-500 transition">
                        Promo
                    </a>
                </li>

                <li>
                    <a href="/about" class="hover:text-orange-500 transition">
                        About Us
                    </a>
                </li>

                <li>
                    <a href="/store" class="hover:text-orange-500 transition">
                        Find a Store
                    </a>
                </li>

            </ul>

            <!-- Right Menu -->
            <div class="flex items-center gap-4">

                <!-- Cart -->
                <a href="/cart"
                    class="relative bg-orange-500 text-white px-5 py-2 rounded-lg hover:bg-orange-600 transition">

                    Cart

                    <span
                        class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">
                        0
                    </span>

                </a>

                <!-- Login -->
                <a href="/login"
                    class="bg-gray-900 text-white px-5 py-2 rounded-lg hover:bg-black transition">

                    Login

                </a>

            </div>

        </div>

    </nav>

    <!-- Content -->
    <main class="pt-24">

        @yield('content')

    </main>

</body>

</html>