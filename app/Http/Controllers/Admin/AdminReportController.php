<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Exports\SalesReportExport;
use Maatwebsite\Excel\Facades\Excel;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::query();

        if ($request->filled('start_date') && $request->filled('end_date')) {

            $query->whereBetween(
                'created_at',
                [
                    $request->start_date . ' 00:00:00',
                    $request->end_date . ' 23:59:59'
                ]
            );
        }

        $orders = $query
            ->latest()
            ->get();

        $totalRevenue = $orders->sum('total_price');

        return view(
            'admin.reports.index',
            [
                'orders' => $orders,
                'totalRevenue' => $totalRevenue
            ]
        );
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(
            new SalesReportExport(
                $request->start_date,
                $request->end_date
            ),
            'laporan_penjualan_' . now()->format('Ymd_His') . '.xlsx'
        );
    }
}