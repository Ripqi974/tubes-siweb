@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-8">
    <h1 class="text-4xl font-bold">Menu</h1>

    <a
        href="{{ route('menus.create') }}"
        class="bg-yellow-500 text-black px-5 py-2 rounded-lg"
    >
        Add Menu
    </a>
</div>

<div class="grid md:grid-cols-3 gap-8">
    @foreach($menus as $menu)
        <div class="bg-gray-900 rounded-xl overflow-hidden">

            <img
                src="{{ asset('storage/' . $menu->image) }}"
                class="w-full h-60 object-cover"
            >

            <div class="p-5">
                <h2 class="text-2xl font-bold">
                    {{ $menu->name }}
                </h2>

                <p class="text-gray-400 mt-2">
                    {{ $menu->description }}
                </p>

                <p class="mt-4 text-yellow-400 font-bold">
                    Rp {{ number_format($menu->price) }}
                </p>

                <div class="flex gap-3 mt-5">

                    <a
                        href="{{ route('menus.edit', $menu->id) }}"
                        class="bg-blue-500 px-4 py-2 rounded"
                    >
                        Edit
                    </a>

                    <form
                        action="{{ route('menus.destroy', $menu->id) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button class="bg-red-500 px-4 py-2 rounded">
                            Delete
                        </button>
                    </form>

                </div>
            </div>
        </div>
    @endforeach
</div>

@endsection