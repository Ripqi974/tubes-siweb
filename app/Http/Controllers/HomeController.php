<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Menu;
use App\Models\Promo;
use App\Models\Location;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->latest()->take(6)->get();
        $promos = Promo::latest()->get();
        $galleries = Gallery::all();
        $locations = Location::all();

        return view('home', compact(
            'menus',
            'promos',
            'galleries',
            'locations'
        ));
    }
}