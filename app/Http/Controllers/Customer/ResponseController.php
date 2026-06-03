<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Response;

class ResponseController extends Controller
{
    public function index()
    {
        return view('customer.response');
    }

    public function store(Request $request)
    {
        Response::create([

            'name' => $request->name,

            'email' => $request->email,

            'type' => $request->type,

            'menu_name' => $request->menu_name,

            'message' => $request->message
        ]);

        return back()->with(
            'success',
            'Terima kasih atas masukan Anda'
        );
    }
}