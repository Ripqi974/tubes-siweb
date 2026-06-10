@extends('layouts.customer')

@section('content')

<!-- HERO -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- glow -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-400/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10">
            💬 We Value Your Opinion
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Customer Feedback
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-2xl mx-auto mt-6">
            Kritik, saran, dan masukan Anda membantu CafeMeet menjadi lebih baik
        </p>

    </div>
</section>

<!-- FORM -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto">

            @if(session('success'))
            <div class="bg-green-100 border border-green-200 text-green-700 p-5 rounded-2xl mb-8 shadow-sm">
                {{ session('success') }}
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-5 rounded-2xl mb-8">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- CARD -->
            <div class="bg-white/80 backdrop-blur-md border border-green-100 rounded-3xl shadow-sm p-10">

                <form action="/response" method="POST">
                    @csrf

                    <div class="grid md:grid-cols-2 gap-6">

                        <!-- NAME -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- EMAIL -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                placeholder="example@gmail.com"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- TYPE -->
                        <div class="md:col-span-2">
                            <label class="block mb-2 font-semibold text-gray-700">Feedback Type</label>
                            <select name="type"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">

                                <option value="food">🍽 Kritik Makanan</option>
                                <option value="drink">🥤 Kritik Minuman</option>
                                <option value="service">🛎 Kritik Pelayanan</option>
                                <option value="atmosphere">🌿 Suasana Cafe</option>
                                <option value="new_menu">✨ Usulan Menu Baru</option>

                            </select>
                        </div>

                        <!-- MENU -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Menu Name (Optional)</label>
                            <input type="text" name="menu_name" value="{{ old('menu_name') }}"
                                placeholder="Contoh: Cappuccino"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- RATING -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Rating</label>
                            <select name="rating"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">

                                <option value="5">⭐⭐⭐⭐⭐ Sangat Puas</option>
                                <option value="4">⭐⭐⭐⭐ Puas</option>
                                <option value="3">⭐⭐⭐ Cukup</option>
                                <option value="2">⭐⭐ Kurang</option>
                                <option value="1">⭐ Tidak Puas</option>

                            </select>
                        </div>

                        <!-- MESSAGE -->
                        <div class="md:col-span-2">
                            <label class="block mb-2 font-semibold text-gray-700">Message</label>
                            <textarea name="message" rows="5"
                                placeholder="Tulis kritik, saran, atau pengalaman Anda di CafeMeet..."
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">{{ old('message') }}</textarea>
                        </div>

                    </div>

                    <!-- INFO -->
                    <div class="mt-8 bg-green-50 border border-green-100 rounded-2xl p-6">

                        <h3 class="font-bold text-green-700 mb-2">
                            Informasi
                        </h3>

                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Kritik dan saran langsung diterima oleh admin CafeMeet.</li>
                            <li>• Masukan Anda sangat berharga untuk peningkatan layanan.</li>
                            <li>• Usulan menu baru akan dipertimbangkan untuk pengembangan.</li>
                        </ul>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl text-lg font-semibold shadow-md transition">

                        Submit Feedback

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection