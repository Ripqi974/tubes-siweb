@extends('layouts.customer')

@section('content')

<section class="py-20 bg-gray-100 min-h-screen">

    <div class="container mx-auto px-6">

        <h1 class="text-5xl font-bold text-gray-800 mb-10">

            Your Cart

        </h1>

        <div class="bg-white rounded-3xl shadow-xl p-10">

            @if($cart && $cart->items->count() > 0)

                @php
                    $total = 0;
                @endphp

                @foreach($cart->items as $item)

                    @php
                        $subtotal = $item->menu->price * $item->quantity;
                        $total += $subtotal;
                    @endphp

                    <div class="flex justify-between items-center border-b py-6">

                        <div class="flex items-center gap-6">

                            <img src="{{ asset('storage/' . $item->menu->image) }}"
                                class="w-24 h-24 object-cover rounded-xl">

                            <div>

                                <h2 class="text-2xl font-bold">

                                    {{ $item->menu->name }}

                                </h2>

                                <p class="text-gray-500">

                                    Qty: {{ $item->quantity }}

                                </p>

                            </div>

                        </div>

                        <div class="text-right">

                            <h3 class="text-2xl font-bold text-orange-500 mb-4">

                                Rp {{ number_format($subtotal) }}

                            </h3>

                            <form action="/cart/remove/{{ $item->id }}"
                                method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    class="bg-red-500 text-white px-5 py-2 rounded-lg">

                                    Remove

                                </button>

                            </form>

                        </div>

                    </div>

                @endforeach

                <div class="mt-10 text-right">

                    <h2 class="text-4xl font-bold text-gray-800 mb-6">

                        Total:
                        Rp {{ number_format($total) }}

                    </h2>

                    <a href="/checkout"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-10 py-5 rounded-xl text-xl">

                        Checkout

                    </a>

                </div>

            @else

                <h2 class="text-3xl text-center text-gray-500">

                    Cart masih kosong

                </h2>

            @endif

        </div>

    </div>

</section>

@endsection