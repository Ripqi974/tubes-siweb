@extends('layouts.customer')

@section('content')

<section class="py-20">

    <div class="container mx-auto">

        <div class="grid md:grid-cols-2 gap-10 items-center">

            <div>

                @if($about && $about->image)

                <img
                    src="{{ asset('storage/'.$about->image) }}"
                    class="rounded-3xl">

                @endif

            </div>

            <div>

                <h1 class="text-5xl font-bold mb-6">

                    {{ $about->cafe_name ?? 'CafeMeet' }}

                </h1>

                <p class="text-lg mb-6">

                    {{ $about->description ?? '-' }}

                </p>

                <p>

                    📍 {{ $about->address ?? '-' }}

                </p>

                <p>

                    ☎ {{ $about->phone ?? '-' }}

                </p>

                <p>

                    ✉ {{ $about->email ?? '-' }}

                </p>

            </div>

        </div>

    </div>

</section>

@endsection