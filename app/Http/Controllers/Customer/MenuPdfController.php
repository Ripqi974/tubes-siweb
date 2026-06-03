<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Barryvdh\DomPDF\Facade\Pdf;

class MenuPdfController extends Controller
{
    public function download()
    {
        $menus = Menu::all();

        $pdf = Pdf::loadView(
            'pdf.menu',
            compact('menus')
        );

        return $pdf->download('menu-cafemeet.pdf');
    }
}