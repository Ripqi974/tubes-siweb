@extends('layouts.customer')

@section('content')

<!-- Header -->
<section class="bg-orange-500 py-20">

    <div class="container mx-auto px-6 text-center text-white">

        <h1 class="text-5xl font-bold mb-4">
            Customer Response
        </h1>

        <p class="text-xl">
            Berikan kritik, saran, dan menu favorit Anda
        </p>

    </div>

</section>

<!-- Response Form -->
<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl p-10">

            <h2 class="text-4xl font-bold text-gray-800 mb-10 text-center">

                Feedback Form

            </h2>

            <form class="space-y-8">

                <!-- Name -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Full Name
                    </label>

                    <input type="text"
                        placeholder="Enter your name"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Favorite Menu -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Favorite Menu
                    </label>

                    <input type="text"
                        placeholder="Favorite food or drink"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- New Menu Suggestion -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        New Menu Suggestion
                    </label>

                    <input type="text"
                        placeholder="Suggest new menu"
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                </div>

                <!-- Feedback -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Feedback
                    </label>

                    <textarea rows="6"
                        placeholder="Write your feedback..."
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>

                </div>

                <!-- Rating -->
                <div>

                    <label class="block mb-3 text-lg font-semibold text-gray-700">
                        Rating
                    </label>

                    <select
                        class="w-full border border-gray-300 rounded-xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-orange-500">

                        <option>⭐ 1</option>
                        <option>⭐ 2</option>
                        <option>⭐ 3</option>
                        <option>⭐ 4</option>
                        <option>⭐ 5</option>

                    </select>

                </div>

                <!-- Button -->
                <button
                    class="w-full bg-orange-500 hover:bg-orange-600 text-white py-4 rounded-xl text-xl font-semibold transition">

                    Submit Feedback

                </button>

            </form>

        </div>

    </div>

</section>

@endsection