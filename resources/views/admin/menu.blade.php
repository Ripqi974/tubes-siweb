@extends('layouts.admin')

@section('content')

<!-- Header -->
<div class="flex justify-between items-center mb-10">

    <div>

        <h1 class="text-5xl font-bold text-gray-800 mb-3">
            Manage Menu
        </h1>

        <p class="text-gray-600">
            Kelola semua menu cafe
        </p>

    </div>

    <button
        class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-4 rounded-xl font-semibold transition">

        Add New Menu

    </button>

</div>

<!-- Table -->
<div class="bg-white rounded-3xl shadow-xl p-10 overflow-x-auto">

    <table class="w-full">

        <thead>

            <tr class="border-b">

                <th class="text-left py-4">Image</th>
                <th class="text-left py-4">Menu Name</th>
                <th class="text-left py-4">Category</th>
                <th class="text-left py-4">Price</th>
                <th class="text-left py-4">Action</th>

            </tr>

        </thead>

        <tbody>

            <tr class="border-b">

                <td class="py-5">

                    <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93"
                        class="w-20 h-20 rounded-xl object-cover">

                </td>

                <td>
                    Cappuccino
                </td>

                <td>
                    Coffee
                </td>

                <td>
                    Rp 25.000
                </td>

                <td class="space-x-3">

                    <button
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg">

                        Edit

                    </button>

                    <button
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                        Delete

                    </button>

                </td>

            </tr>

        </tbody>

    </table>

</div>

@endsection