<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function scan($table)
    {
        session([
            'table_number' => $table
        ]);

        return redirect('/menu');
    }
}