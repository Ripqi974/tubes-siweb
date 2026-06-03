<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservasi;

class AdminReservasiController extends Controller
{
    public function index()
    {
        $reservasis = Reservasi::latest()->get();

        return view('admin.reservasi.index', compact('reservasis'));
    }

    public function update(Request $request, $id)
    {
        $reservasi = Reservasi::findOrFail($id);

        $reservasi->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status reservasi berhasil diperbarui');
    }
}