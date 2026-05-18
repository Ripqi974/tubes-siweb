@extends('layouts.customer')

@section('content')

<!-- Hero -->
<section class="bg-orange-500 py-24">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-6xl font-bold mb-6">
            About CafeMeet
        </h1>

        <p class="text-xl max-w-3xl mx-auto leading-relaxed">

            CafeMeet adalah cafe modern yang menghadirkan pengalaman nongkrong terbaik
            dengan suasana nyaman, makanan premium, dan pelayanan berkualitas.

        </p>

    </div>

</section>

<!-- About Content -->
<section class="py-24 bg-white">

    <div class="container mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">

        <!-- Image -->
        <div>

            <img src="https://images.unsplash.com/photo-1554118811-1e0d58224f24"
                class="rounded-3xl shadow-2xl w-full">

        </div>

        <!-- Text -->
        <div>

            <h2 class="text-5xl font-bold text-gray-800 mb-8">

                Best Place To Relax

            </h2>

            <p class="text-gray-600 text-lg leading-relaxed mb-6">

                CafeMeet hadir untuk memberikan tempat terbaik bagi pelanggan
                yang ingin menikmati kopi premium, makanan lezat, serta suasana nyaman.

            </p>

            <p class="text-gray-600 text-lg leading-relaxed mb-10">

                Dengan desain modern dan pelayanan profesional,
                CafeMeet menjadi pilihan favorit untuk bekerja,
                meeting, maupun berkumpul bersama teman dan keluarga.

            </p>

            <button
                class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-xl text-lg font-semibold transition">

                Visit Now

            </button>

        </div>

    </div>

</section>

<!-- Vision Mission -->
<section class="py-24 bg-gray-100">

    <div class="container mx-auto px-6">

        <div class="grid md:grid-cols-2 gap-10">

            <!-- Vision -->
            <div class="bg-white rounded-3xl p-10 shadow-xl">

                <h2 class="text-4xl font-bold text-orange-500 mb-6">
                    Vision
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed">

                    Menjadi cafe terbaik dengan pengalaman pelanggan yang nyaman,
                    modern, dan berkualitas premium.

                </p>

            </div>

            <!-- Mission -->
            <div class="bg-white rounded-3xl p-10 shadow-xl">

                <h2 class="text-4xl font-bold text-orange-500 mb-6">
                    Mission
                </h2>

                <p class="text-gray-600 text-lg leading-relaxed">

                    Memberikan pelayanan terbaik, menu berkualitas,
                    dan suasana cafe yang nyaman untuk seluruh pelanggan.

                </p>

            </div>

        </div>

    </div>

</section>

@endsection