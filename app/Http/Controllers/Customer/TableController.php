<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;

class TableController extends Controller
{
    public function scan($table)
    {
        $cafeTable = CafeTable::where(
            'table_number',
            $table
        )->first();

        if (!$cafeTable) {

            abort(404, 'Meja tidak ditemukan');
        }

        session()->put(
            'table_number',
            $cafeTable->table_number
        );

        session()->save();

        return redirect('/menu')
            ->with(
                'success',
                'Berhasil memilih meja ' .
                $cafeTable->table_number
            );
    }

    public function reset()
    {
        session()->forget('table_number');

        return redirect('/choose-table')
            ->with(
                'success',
                'Silakan pilih meja kembali'
            );
    }
}