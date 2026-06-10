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

        $totalRevenue = Order::where(
            'payment_status',
            'paid'
        )->sum('total_price');

        $todayRevenue = Order::where(
            'payment_status',
            'paid'
        )
        ->whereDate(
            'created_at',
            today()
        )
        ->sum('total_price');

        $monthRevenue = Order::where(
            'payment_status',
            'paid'
        )
        ->whereMonth(
            'created_at',
            now()->month
        )
        ->whereYear(
            'created_at',
            now()->year
        )
        ->sum('total_price');

        $pendingOrders = Order::where(
            'status',
            'pending'
        )->count();

        $paidOrders = Order::where(
            'payment_status',
            'paid'
        )->count();

        $unpaidOrders = Order::where(
            'payment_status',
            'pending'
        )->count();

        $sales = Order::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('SUM(total_price) as total')
            )
            ->where(
                'payment_status',
                'paid'
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $latestOrders = Order::latest()
            ->take(10)
            ->get();

        return view(
            'admin.dashboard',
            compact(
                'totalMenu',
                'totalOrder',
                'totalReservasi',
                'totalResponse',
                'totalPromo',
                'totalRevenue',
                'todayRevenue',
                'monthRevenue',
                'pendingOrders',
                'paidOrders',
                'unpaidOrders',
                'sales',
                'latestOrders'
            )
        );
    }
}