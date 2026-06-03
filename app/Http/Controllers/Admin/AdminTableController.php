<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeTable;

class AdminTableController extends Controller
{
    public function index()
    {
        $tables = CafeTable::all();

        return view(
            'admin.table.index',
            compact('tables')
        );
    }

    public function generate()
    {
        for ($i = 1; $i <= 20; $i++) {

            CafeTable::firstOrCreate([
                'table_number' => 'MEJA-' . $i
            ]);
        }

        return back();
    }
}