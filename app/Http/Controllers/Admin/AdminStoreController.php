<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Store;

class AdminStoreController extends Controller
{
    public function index()
    {
        $stores = Store::all();

        return view(
            'admin.store.index',
            compact('stores')
        );
    }

    public function create()
    {
        return view('admin.store.create');
    }

    public function store(Request $request)
    {
        Store::create($request->all());

        return redirect('/admin/store');
    }

    public function destroy($id)
    {
        Store::destroy($id);

        return back();
    }
}