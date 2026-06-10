@extends('layouts.customer')

@section('content')

<!-- HERO -->
<section class="relative bg-[#0f3d2e] py-28 overflow-hidden">

    <!-- glow -->
    <div class="absolute -top-40 -left-40 w-[600px] h-[600px] bg-green-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[700px] h-[700px] bg-emerald-400/10 rounded-full blur-3xl"></div>

    <div class="container mx-auto px-6 text-center relative z-10">

        <span class="inline-block bg-white/10 backdrop-blur-md text-white px-6 py-3 rounded-full border border-white/10">
            📅 Easy & Fast Booking
        </span>

        <h1 class="text-5xl md:text-6xl font-bold text-white mt-8">
            Reservasi Meja
        </h1>

        <p class="text-green-100 text-lg md:text-xl max-w-2xl mx-auto mt-6">
            Pesan meja terlebih dahulu untuk pengalaman terbaik di CafeMeet
        </p>

    </div>
</section>

<!-- FORM -->
<section class="bg-[#f5fbf7] py-28">

    <div class="container mx-auto px-6">

        <div class="max-w-3xl mx-auto">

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

                <form action="/reservasi" method="POST">
                    @csrf

                    <div class="grid md:grid-cols-2 gap-6">

                        <!-- NAME -->
                        <div class="md:col-span-2">
                            <label class="block mb-2 font-semibold text-gray-700">Full Name</label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Masukkan nama lengkap"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- PHONE -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Phone Number</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                placeholder="08xxxxxxxxxx"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- PEOPLE -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Total People</label>
                            <input type="number" min="1" name="total_people" value="{{ old('total_people') }}"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- DATE -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Date</label>
                            <input type="date" name="reservation_date" value="{{ old('reservation_date') }}"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- TIME -->
                        <div>
                            <label class="block mb-2 font-semibold text-gray-700">Time</label>
                            <input type="time" name="reservation_time" value="{{ old('reservation_time') }}"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">
                        </div>

                        <!-- NOTES -->
                        <div class="md:col-span-2">
                            <label class="block mb-2 font-semibold text-gray-700">Notes</label>
                            <textarea name="notes" rows="4"
                                placeholder="Permintaan khusus (opsional)"
                                class="w-full border border-gray-200 rounded-2xl px-5 py-4 focus:ring-2 focus:ring-green-500 focus:outline-none transition">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <!-- INFO -->
                    <div class="mt-8 bg-green-50 border border-green-100 rounded-2xl p-6">

                        <h3 class="font-bold text-green-700 mb-2">
                            Informasi Reservasi
                        </h3>

                        <ul class="text-gray-600 text-sm space-y-1">
                            <li>• Reservasi akan dikonfirmasi oleh admin.</li>
                            <li>• Harap datang sesuai waktu yang dipilih.</li>
                            <li>• Reservasi dapat dibatalkan jika terlambat lebih dari 30 menit.</li>
                        </ul>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full mt-8 bg-green-600 hover:bg-green-700 text-white py-4 rounded-2xl text-lg font-semibold shadow-md transition">

                        Reserve Table

                    </button>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection