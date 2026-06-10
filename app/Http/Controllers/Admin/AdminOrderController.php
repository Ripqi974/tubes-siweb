<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use App\Mail\PaidInvoiceMail;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }

    public function updateStatus(
        Request $request,
        $id
    )
    {
        $order = Order::findOrFail($id);

        $order->status = $request->status;

        /*
        |--------------------------------------------------------------------------
        | Jika status selesai
        |--------------------------------------------------------------------------
        */

        if (
            $request->status == 'completed'
        ) {

            $order->payment_status = 'paid';

            $order->save();

            /*
            |--------------------------------------------------------------------------
            | Kirim invoice lunas
            |--------------------------------------------------------------------------
            */

            Mail::to(
                $order->customer_email
            )->send(
                new PaidInvoiceMail($order)
            );

        } else {

            $order->save();
        }

        return back()->with(
            'success',
            'Status berhasil diperbarui'
        );
    }
}