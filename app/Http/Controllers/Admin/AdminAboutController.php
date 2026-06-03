<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\AboutUs;

class AdminAboutController extends Controller
{
    public function index()
    {
        $about = AboutUs::first();

        return view(
            'admin.about.index',
            compact('about')
        );
    }

    public function update(Request $request)
    {
        $about = AboutUs::first();

        if (!$about) {

            $about = new AboutUs();
        }

        if ($request->hasFile('image')) {

            $about->image = $request
                ->file('image')
                ->store('about', 'public');
        }

        $about->cafe_name = $request->cafe_name;

        $about->description = $request->description;

        $about->address = $request->address;

        $about->phone = $request->phone;

        $about->email = $request->email;

        $about->save();

        return back()->with(
            'success',
            'Data berhasil diperbarui'
        );
    }
}