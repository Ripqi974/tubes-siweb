<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPendingMail;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::with('items.menu')
            ->where(
                'session_id',
                $request->session()->getId()
            )
            ->first();

        if (!$cart || $cart->items->count() == 0) {

            return redirect('/cart')
                ->with('error', 'Keranjang kosong');
        }
        if (!session('table_number')) {

    return redirect('/choose-table')
        ->with(
            'error',
            'Silakan scan QR meja terlebih dahulu'
        );
}

        return view(
            'customer.checkout',
            compact('cart')
        );
    }

    public function store(Request $request)
    {
        $request->validate([

    'customer_name' => 'required|string|max:255',

    'customer_email' => 'required|email',

    'payment_method' => 'required'
]);

        $cart = Cart::with('items.menu')
            ->where(
                'session_id',
                $request->session()->getId()
            )
            ->first();

        if (!$cart || $cart->items->count() == 0) {

            return redirect('/cart')
                ->with('error', 'Keranjang kosong');
        }

        $total = 0;

        foreach ($cart->items as $item) {

            $total +=
                $item->menu->price *
                $item->quantity;
        }

        $order = Order::create([

    'invoice_number' =>
        'INV-' . date('Ymd') . '-' . strtoupper(uniqid()),

    'customer_name' =>
        $request->customer_name,

    'customer_email' =>
        $request->customer_email,
        
        'phone' => '-',

    'table_number' =>
        session('table_number', 'Take Away'),

    'total_price' =>
        $total,

    'payment_method' =>
        $request->payment_method,

    'status' =>
        'pending',

    'payment_status' =>
        'pending'
]);

        foreach ($cart->items as $item) {

            OrderItem::create([

                'order_id' =>
                    $order->id,

                'menu_id' =>
                    $item->menu_id,

                'quantity' =>
                    $item->quantity,

                'price' =>
                    $item->menu->price
            ]);
        }

        $cart->items()->delete();

Mail::to(
    $order->customer_email
)->send(
    new OrderPendingMail($order)
);

session()->forget('table_number');

return redirect(
    '/invoice/'.$order->id
);
    }
}
