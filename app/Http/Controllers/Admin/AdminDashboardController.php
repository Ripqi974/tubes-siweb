<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Reservasi;
use App\Models\Response;
use App\Models\Promo;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMenu = Menu::count();

        $totalOrder = Order::count();

        $totalReservasi = Reservasi::count();

        $totalResponse = Response::count();

        $totalPromo = Promo::count();

        $totalRevenue = Order::sum('total_price');

        $sales = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_price) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $pendingOrders = Order::where(
            'status',
            'pending'
        )->count();

        return view(
            'admin.dashboard',
            compact(
                'totalMenu',
                'totalOrder',
                'totalReservasi',
                'totalResponse',
                'totalPromo',
                'totalRevenue',
                'sales',
                'pendingOrders'
            )
        );
    }
}