<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Promo;

class AdminPromoController extends Controller
{
    public function index()
    {
        $promos = Promo::latest()->get();

        return view('admin.promo.index', compact('promos'));
    }

    public function create()
    {
        return view('admin.promo.create');
    }

    public function store(Request $request)
    {
        $image = null;

        if ($request->hasFile('image')) {

            $image = $request->file('image')
                ->store('promo', 'public');
        }

        Promo::create([

            'title' => $request->title,

            'description' => $request->description,

            'image' => $image,

            'start_date' => $request->start_date,

            'end_date' => $request->end_date
        ]);

        return redirect('/admin/promo');
    }

    public function destroy($id)
    {
        Promo::destroy($id);

        return back();
    }
}