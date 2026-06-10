@extends('layouts.customer')

@section('content')

<section class="relative min-h-screen py-24 bg-[#f5fbf7] overflow-hidden">

    <!-- BACKGROUND DECOR -->
    <div class="absolute -top-40 -left-40 w-[500px] h-[500px] bg-green-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[600px] h-[600px] bg-green-100/40 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 relative z-10">

        <!-- HEADER -->
        <div class="text-center mb-16">

            <h1 class="text-5xl font-bold text-gray-800 mb-5 tracking-tight">
                Pilih Cara Melihat Menu
            </h1>

            <p class="text-lg text-gray-600 max-w-2xl mx-auto leading-relaxed">
                Jika Anda berada di cafe, silakan scan QR meja terlebih dahulu.
                Jika melakukan reservasi online, Anda dapat mengunduh menu PDF.
            </p>

        </div>

        <!-- OPTIONS -->
        <div class="grid md:grid-cols-2 gap-10 max-w-6xl mx-auto">

            <!-- SCAN QR -->
            <div class="group relative bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm hover:shadow-2xl hover:-translate-y-2 transition p-10 overflow-hidden">

                <!-- glow -->
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-green-200/40 rounded-full blur-2xl"></div>

                <div class="relative text-center">

                    <div class="w-20 h-20 mx-auto bg-green-100 text-green-700 rounded-2xl flex items-center justify-center text-4xl shadow-sm group-hover:scale-110 transition">
                        📱
                    </div>

                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                        Scan QR Meja
                    </h2>

                    <p class="text-gray-500 leading-relaxed mb-8">
                        Untuk pelanggan yang sedang berada di cafe.
                        Scan QR yang tersedia di meja untuk langsung memesan.
                    </p>

                    <button
                        onclick="openScanner()"
                        class="bg-green-600 hover:bg-green-700 text-white px-8 py-4 rounded-2xl font-semibold shadow-md transition">

                        Scan QR Sekarang

                    </button>

                </div>

            </div>

            <!-- DOWNLOAD MENU -->
            <div class="group relative bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm hover:shadow-2xl hover:-translate-y-2 transition p-10 overflow-hidden">

                <!-- glow -->
                <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-amber-200/30 rounded-full blur-2xl"></div>

                <div class="relative text-center">

                    <div class="w-20 h-20 mx-auto bg-amber-100 text-amber-700 rounded-2xl flex items-center justify-center text-4xl shadow-sm group-hover:scale-110 transition">
                        📄
                    </div>

                    <h2 class="text-3xl font-bold text-gray-800 mt-6 mb-4">
                        Download Menu PDF
                    </h2>

                    <p class="text-gray-500 leading-relaxed mb-8">
                        Untuk pelanggan reservasi online yang ingin melihat menu sebelum datang ke cafe.
                    </p>

                    <a
                        href="/menu/download/pdf"
                        class="inline-block bg-amber-600 hover:bg-amber-700 text-white px-8 py-4 rounded-2xl font-semibold shadow-md transition">

                        Download Menu

                    </a>

                </div>

            </div>

        </div>

        <!-- SCANNER -->
        <div id="scanner-container" class="mt-16 hidden">

            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-10">

                <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">
                    Scan QR Code
                </h2>

                <div id="reader" class="max-w-md mx-auto rounded-2xl overflow-hidden"></div>

            </div>

        </div>

    </div>

</section>

<!-- QR SCANNER -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>

function openScanner()
{
    document.getElementById('scanner-container').classList.remove('hidden');
    document.getElementById('reader').innerHTML = '';

    const scanner = new Html5QrcodeScanner(
        "reader",
        {
            fps: 10,
            qrbox: 250
        }
    );

    scanner.render(

        function(decodedText)
        {
            scanner.clear();
            window.location.href = decodedText;
        },

        function(error)
        {
            // ignore error
        }

    );
}

</script>

@endsection