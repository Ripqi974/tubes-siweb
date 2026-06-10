@extends('layouts.customer')

@section('content')

<!-- HERO -->
<section class="relative min-h-screen flex items-center bg-[#0f3d2e] overflow-hidden">

    <!-- Background Glow -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-400/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-300/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">

        <div class="grid md:grid-cols-2 gap-14 items-center">

            <!-- LEFT -->
            <div>

                <span class="inline-block bg-white/10 text-white px-6 py-3 rounded-full backdrop-blur-md border border-white/10">
                    ☕ Premium Cafe Experience
                </span>

                <h1 class="text-5xl md:text-7xl font-bold text-white leading-tight mt-8">
                    Tempat Terbaik Untuk
                    <span class="text-green-300">Nongkrong</span>,
                    Bekerja & Bersantai
                </h1>

                <p class="text-green-100 text-lg mt-6 leading-relaxed">
                    CafeMeet menghadirkan kopi premium, makanan berkualitas,
                    dan sistem pemesanan digital modern yang cepat dan nyaman.
                </p>

                <div class="flex gap-4 mt-10">

                    <a href="/menu"
                       class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg transition">
                        Explore Menu
                    </a>

                    <a href="/reservasi"
                       class="border border-white/30 text-white hover:bg-white hover:text-green-900 px-8 py-4 rounded-2xl font-semibold transition">
                        Reservasi
                    </a>

                </div>

            </div>

            <!-- RIGHT IMAGE -->
            <div class="relative">

                <div class="absolute inset-0 bg-green-400/20 blur-2xl rounded-full"></div>

                <img
                    src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
                    class="relative rounded-3xl shadow-2xl w-full object-cover">

            </div>

        </div>

    </div>
</section>

<!-- KPI STATS -->
<section class="py-20 bg-white">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-4 gap-6">

            <div class="bg-green-50 p-8 rounded-3xl text-center hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-green-700">100+</h2>
                <p class="text-gray-600 mt-2">Menu Premium</p>
            </div>

            <div class="bg-green-50 p-8 rounded-3xl text-center hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-green-700">5000+</h2>
                <p class="text-gray-600 mt-2">Happy Customer</p>
            </div>

            <div class="bg-green-50 p-8 rounded-3xl text-center hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-green-700">4.9</h2>
                <p class="text-gray-600 mt-2">Rating Experience</p>
            </div>

            <div class="bg-green-50 p-8 rounded-3xl text-center hover:shadow-lg transition">
                <h2 class="text-4xl font-bold text-green-700">24/7</h2>
                <p class="text-gray-600 mt-2">Service Support</p>
            </div>

        </div>

    </div>
</section>

<!-- ABOUT -->
<section class="py-28 bg-gradient-to-b from-white to-green-50">

    <div class="container mx-auto px-6">

        <div class="max-w-5xl mx-auto text-center">

            <span class="text-green-700 font-semibold">
                Tentang CafeMeet
            </span>

            <h2 class="text-5xl font-bold text-gray-800 mt-4 mb-8">
                Lebih dari Sekedar Coffee Shop
            </h2>

            <p class="text-gray-600 text-lg leading-relaxed">
                CafeMeet adalah tempat yang dirancang untuk memberikan pengalaman terbaik
                dalam menikmati kopi, bekerja, dan bersantai.
                Dengan sistem digital modern, kami menghadirkan kemudahan dari QR ordering
                hingga reservasi online dalam satu platform.
            </p>

        </div>

        <!-- Feature Cards -->
        <div class="grid md:grid-cols-3 gap-8 mt-16">

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-green-700 mb-3">☕ Premium Coffee</h3>
                <p class="text-gray-600">
                    Kopi berkualitas tinggi dengan cita rasa terbaik setiap hari.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-green-700 mb-3">📱 Smart Ordering</h3>
                <p class="text-gray-600">
                    Pesan makanan langsung dari meja menggunakan QR Code.
                </p>
            </div>

            <div class="bg-white p-8 rounded-3xl shadow-sm hover:shadow-xl transition">
                <h3 class="text-xl font-bold text-green-700 mb-3">📅 Easy Reservation</h3>
                <p class="text-gray-600">
                    Booking meja lebih cepat dan praktis tanpa antri.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-24 bg-[#0f3d2e] text-center relative overflow-hidden">

    <div class="absolute -top-32 left-0 w-[500px] h-[500px] bg-green-400/10 blur-3xl rounded-full"></div>

    <div class="container mx-auto px-6 relative z-10">

        <h2 class="text-5xl font-bold text-white mb-6">
            Ready to Experience CafeMeet?
        </h2>

        <p class="text-green-100 text-lg mb-10">
            Temukan menu favorit dan nikmati pengalaman terbaik bersama kami.
        </p>

        <a href="/menu"
           class="bg-green-500 hover:bg-green-600 text-white px-10 py-4 rounded-2xl font-semibold shadow-lg transition">

            Get Started

        </a>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-black py-10">

    <div class="container mx-auto px-6 text-center">

        <h2 class="text-2xl font-bold text-white">
            CafeMeet
        </h2>

        <p class="text-gray-400 mt-2">
            © 2026 CafeMeet. All Rights Reserved.
        </p>

    </div>

</footer>

@endsection