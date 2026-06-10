@extends('layouts.customer')

@section('content')

<!-- HERO ABOUT -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- Glow Background -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-400/20 blur-3xl rounded-full"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-300/10 blur-3xl rounded-full"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10">
            🌿 Our Story
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Tentang CafeMeet
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-2xl mx-auto mt-6">
            Lebih dari sekadar coffee shop — kami menciptakan pengalaman, suasana, dan cerita dalam setiap cangkir kopi.
        </p>

    </div>
</section>

<!-- MAIN CONTENT -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        <div class="grid lg:grid-cols-2 gap-14 items-center">

            <!-- IMAGE -->
            <div class="relative">

                <div class="absolute inset-0 bg-green-300/20 blur-3xl rounded-full"></div>

                @if($about && $about->image)

                    <img
                        src="{{ asset('storage/'.$about->image) }}"
                        class="relative w-full h-[520px] object-cover rounded-3xl shadow-2xl">

                @else

                    <div class="w-full h-[520px] bg-green-100 rounded-3xl flex items-center justify-center shadow-xl">

                        <span class="text-green-700 text-2xl font-bold">
                            CafeMeet
                        </span>

                    </div>

                @endif

            </div>

            <!-- CONTENT -->
            <div>

                <span class="text-green-700 font-semibold">
                    About Us
                </span>

                <h2 class="text-4xl font-bold text-gray-800 mt-4 mb-6 leading-tight">
                    {{ $about->cafe_name ?? 'CafeMeet' }}
                </h2>

                <div class="w-24 h-1 bg-green-600 rounded-full mb-8"></div>

                <p class="text-gray-600 text-lg leading-relaxed mb-10">
                    {{ $about->description ?? 'CafeMeet adalah tempat terbaik untuk menikmati kopi berkualitas, makanan lezat, dan suasana nyaman bersama keluarga maupun teman.' }}
                </p>

                <!-- HIGHLIGHT CARDS -->
                <div class="grid sm:grid-cols-2 gap-6">

                    <div class="bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl transition">
                        <h3 class="text-green-700 font-bold mb-2">☕ Quality Coffee</h3>
                        <p class="text-gray-600 text-sm">
                            Biji kopi pilihan dengan proses terbaik.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl transition">
                        <h3 class="text-green-700 font-bold mb-2">🌿 Cozy Atmosphere</h3>
                        <p class="text-gray-600 text-sm">
                            Suasana nyaman untuk kerja & santai.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl transition">
                        <h3 class="text-green-700 font-bold mb-2">📱 Smart System</h3>
                        <p class="text-gray-600 text-sm">
                            QR order & reservasi digital modern.
                        </p>
                    </div>

                    <div class="bg-white p-6 rounded-3xl shadow-sm hover:shadow-xl transition">
                        <h3 class="text-green-700 font-bold mb-2">👨‍🍳 Best Experience</h3>
                        <p class="text-gray-600 text-sm">
                            Pelayanan cepat & ramah pelanggan.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- VALUES -->
<section class="py-28 bg-white">

    <div class="container mx-auto px-6 text-center">

        <h2 class="text-5xl font-bold text-gray-800 mb-6">
            Our Values
        </h2>

        <p class="text-gray-500 max-w-2xl mx-auto mb-16">
            Prinsip yang membuat CafeMeet berbeda dari coffee shop lainnya.
        </p>

        <div class="grid md:grid-cols-3 gap-10">

            <div class="bg-green-50 p-10 rounded-3xl hover:shadow-xl transition">
                <div class="text-4xl mb-4">🌱</div>
                <h3 class="text-xl font-bold text-green-700 mb-3">Sustainability</h3>
                <p class="text-gray-600">
                    Menggunakan bahan dan proses yang ramah lingkungan.
                </p>
            </div>

            <div class="bg-green-50 p-10 rounded-3xl hover:shadow-xl transition">
                <div class="text-4xl mb-4">🤝</div>
                <h3 class="text-xl font-bold text-green-700 mb-3">Community</h3>
                <p class="text-gray-600">
                    Menjadi tempat berkumpul dan berinteraksi positif.
                </p>
            </div>

            <div class="bg-green-50 p-10 rounded-3xl hover:shadow-xl transition">
                <div class="text-4xl mb-4">☕</div>
                <h3 class="text-xl font-bold text-green-700 mb-3">Quality</h3>
                <p class="text-gray-600">
                    Konsistensi rasa dan pelayanan terbaik setiap hari.
                </p>
            </div>

        </div>

    </div>
</section>

<!-- CTA -->
<section class="py-24 bg-[#0f3d2e] text-center relative overflow-hidden">

    <div class="absolute -top-40 left-0 w-[600px] h-[600px] bg-green-400/10 blur-3xl rounded-full"></div>

    <div class="container mx-auto px-6 relative z-10">

        <h2 class="text-5xl font-bold text-white mb-6">
            Experience CafeMeet Yourself
        </h2>

        <p class="text-green-100 text-lg mb-10">
            Datang dan rasakan sendiri suasana, rasa, dan pengalaman terbaik kami.
        </p>

        <a href="/menu"
           class="bg-green-500 hover:bg-green-600 text-white px-10 py-4 rounded-2xl font-semibold shadow-lg transition">

            Explore Menu

        </a>

    </div>
</section>

@endsection