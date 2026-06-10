<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CafeMeet</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-black">

<section class="min-h-screen relative flex items-center overflow-hidden">

    <!-- BACKGROUND IMAGE -->
    <div class="absolute inset-0 scale-110">
        <img
            src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
            class="w-full h-full object-cover">
    </div>

    <!-- LAYER GRADIENT (cinematic depth) -->
    <div class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/60 to-black/40"></div>

    <!-- GREEN GLOW DECOR -->
    <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-green-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-green-400/10 rounded-full blur-3xl"></div>

    <!-- CONTENT -->
    <div class="container mx-auto px-6 relative z-10">

        <div class="max-w-3xl">

            <!-- BADGE -->
            <span class="inline-flex items-center bg-green-500/20 text-green-200 px-6 py-2 rounded-full font-medium border border-green-400/30 backdrop-blur-md">

                ☕ Premium Cafe & Working Space

            </span>

            <!-- TITLE -->
            <h1 class="text-6xl md:text-7xl font-bold text-white mt-8 leading-tight">

                Welcome To
                <span class="text-green-400 drop-shadow-lg">
                    CafeMeet
                </span>

            </h1>

            <!-- DESCRIPTION -->
            <p class="text-xl text-gray-200 mt-8 leading-relaxed max-w-2xl">

                Nikmati pengalaman nongkrong terbaik dengan kopi premium,
                makanan berkualitas, serta sistem pemesanan digital melalui
                QR Code dan reservasi online.

            </p>

            <!-- CTA -->
            <div class="flex flex-wrap gap-4 mt-10">

                <a href="/home"
                    class="bg-green-500 hover:bg-green-600 text-white px-8 py-4 rounded-2xl font-semibold shadow-lg transition">

                    Explore Cafe

                </a>

            </div>

            <!-- FEATURE CARDS -->
            <div class="grid md:grid-cols-3 gap-6 mt-16">

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition">

                    <div class="text-4xl mb-3">☕</div>

                    <h3 class="text-white font-bold text-xl mb-2">
                        Premium Coffee
                    </h3>

                    <p class="text-gray-300 text-sm">
                        Kopi premium dengan cita rasa terbaik.
                    </p>

                </div>

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition">

                    <div class="text-4xl mb-3">📱</div>

                    <h3 class="text-white font-bold text-xl mb-2">
                        QR Ordering
                    </h3>

                    <p class="text-gray-300 text-sm">
                        Pesan menu langsung dari meja menggunakan QR Code.
                    </p>

                </div>

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-6 text-center border border-white/10 hover:bg-white/15 transition">

                    <div class="text-4xl mb-3">📅</div>

                    <h3 class="text-white font-bold text-xl mb-2">
                        Online Reservation
                    </h3>

                    <p class="text-gray-300 text-sm">
                        Reservasi meja lebih mudah dan cepat.
                    </p>

                </div>

            </div>

            <!-- STATS -->
            <div class="grid grid-cols-3 gap-6 mt-12 max-w-2xl">

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-5 text-center border border-white/10">

                    <h2 class="text-3xl font-bold text-white">100+</h2>
                    <p class="text-gray-300">Menu</p>

                </div>

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-5 text-center border border-white/10">

                    <h2 class="text-3xl font-bold text-white">5000+</h2>
                    <p class="text-gray-300">Customer</p>

                </div>

                <div class="bg-white/10 backdrop-blur-xl rounded-2xl p-5 text-center border border-white/10">

                    <h2 class="text-3xl font-bold text-white">4.9★</h2>
                    <p class="text-gray-300">Rating</p>

                </div>

            </div>

        </div>

    </div>

</section>

</body>

</html>