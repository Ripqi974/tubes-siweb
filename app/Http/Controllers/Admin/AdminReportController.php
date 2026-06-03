<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    public function download()
    {
        $orders = Order::latest()->get();

        $totalRevenue = Order::sum('total_price');

        $pdf = Pdf::loadView(
            'admin.report.pdf',
            compact(
                'orders',
                'totalRevenue'
            )
        );

        return $pdf->download(
            'laporan-penjualan.pdf'
        );
    }
}