<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Response;

class AdminResponseController extends Controller
{
    public function index()
    {
        $responses = Response::latest()->get();

        return view(
            'admin.response.index',
            compact('responses')
        );
    }
}