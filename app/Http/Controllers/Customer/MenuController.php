<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;

class MenuController extends Controller
{
    public function index()
    {
        if (!session()->has('table_number')) {

            return redirect('/choose-table');
        }

        $menus = Menu::with('category')->get();

        return view(
            'customer.menu',
            compact('menus')
        );
    }
}