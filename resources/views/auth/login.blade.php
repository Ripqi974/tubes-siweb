<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CafeMeet</title>

    @vite(['resources/css/app.css'])

</head>

<body class="min-h-screen bg-[#f4fbf7] flex items-center justify-center px-4">

<!-- BACKGROUND DECOR -->
<div class="absolute top-0 left-0 w-[500px] h-[500px] bg-green-300/20 rounded-full blur-3xl"></div>
<div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-emerald-300/20 rounded-full blur-3xl"></div>

<div class="relative w-full max-w-6xl">

    <div class="grid md:grid-cols-2 bg-white rounded-3xl shadow-2xl overflow-hidden">

        <!-- LEFT SIDE -->
        <div class="relative bg-gradient-to-br from-green-700 via-green-600 to-emerald-600 p-14 text-white flex flex-col justify-center">

            <!-- glow -->
            <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_left,_white,transparent_60%)]"></div>

            <div class="relative z-10">

                <h1 class="text-5xl font-bold mb-4">
                    CafeMeet
                </h1>

                <p class="text-green-100 text-lg leading-relaxed">
                    Sistem manajemen cafe modern untuk mengelola menu, reservasi,
                    order, promo, dan laporan dalam satu platform.
                </p>

                <div class="mt-10">
                    <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6">
                        <p class="text-sm text-green-100">
                            ☕ “Good coffee, better experience, best system.”
                        </p>
                    </div>
                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="p-14">

            <div class="mb-10">

                <h2 class="text-3xl font-bold text-gray-800">
                    Welcome Back
                </h2>

                <p class="text-gray-500 mt-2">
                    Login untuk mengakses dashboard CafeMeet
                </p>

            </div>

            @if(session('status'))
                <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-2xl mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <!-- EMAIL -->
                <div class="mb-6">

                    <label class="block mb-2 font-semibold text-gray-700">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full bg-green-50 border border-green-100 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500">

                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <!-- PASSWORD -->
                <div class="mb-6">

                    <label class="block mb-2 font-semibold text-gray-700">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full bg-green-50 border border-green-100 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-green-500">

                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <!-- OPTIONS -->
                <div class="flex items-center justify-between mb-8">

                    <label class="flex items-center gap-2 text-gray-600">

                        <input type="checkbox" name="remember" class="rounded text-green-600">

                        Remember me

                    </label>

                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}"
                           class="text-green-600 hover:text-green-700 font-medium">
                            Forgot password?
                        </a>
                    @endif

                </div>

                <!-- BUTTON -->
                <button
                    type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-4 rounded-2xl shadow-lg transition">

                    Sign In

                </button>

            </form>

            <!-- FOOT NOTE -->
            <p class="text-center text-gray-400 text-sm mt-8">
                © 2026 CafeMeet System
            </p>

        </div>

    </div>

</div>

</body>

</html>