<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function landing()
    {
        return view('customer.landing');
    }

    public function home()
    {
        return view('customer.home');
    }

    public function about()
    {
        return view('customer.about');
    }
}