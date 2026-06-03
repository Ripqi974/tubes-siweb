@extends('layouts.admin')

@section('content')

<h1 class="text-5xl font-bold mb-10">

    Customer Feedback

</h1>

<div class="bg-white rounded-3xl shadow-xl p-10">

    <table class="w-full">

        <thead>

            <tr>

                <th class="text-left py-4">
                    Name
                </th>

                <th class="text-left py-4">
                    Type
                </th>

                <th class="text-left py-4">
                    Menu
                </th>

                <th class="text-left py-4">
                    Message
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($responses as $response)

            <tr class="border-b">

                <td class="py-4">

                    {{ $response->name }}

                </td>

                <td>

                    {{ $response->type }}

                </td>

                <td>

                    {{ $response->menu_name }}

                </td>

                <td>

                    {{ $response->message }}

                </td>

            </tr>

            @endforeach

        </tbody>

    </table>

</div>

@endsection