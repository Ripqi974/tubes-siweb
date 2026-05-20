<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Reservasi;

class ReservasiController extends Controller
{
    public function index()
    {
        return view('customer.reservasi');
    }

    public function store(Request $request)
    {
        Reservasi::create([

            'name' => $request->name,

            'phone' => $request->phone,

            'total_people' => $request->total_people,

            'reservation_date' => $request->reservation_date,

            'reservation_time' => $request->reservation_time,

            'notes' => $request->notes,

            'status' => 'pending'
        ]);

        return back()->with('success', 'Reservasi berhasil dibuat');
    }
}