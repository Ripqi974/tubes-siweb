<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = Cart::where(
            'session_id',
            $request->session()->getId()
        )->first();

        return view('customer.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = Cart::where(
            'session_id',
            $request->session()->getId()
        )->first();

        $total = 0;

        foreach ($cart->items as $item) {

            $total += $item->menu->price * $item->quantity;
        }

        $order = Order::create([

            'customer_name' => $request->customer_name,

            'phone' => $request->phone,

            'table_number' => $request->table_number,

            'total_price' => $total,

            'payment_method' => $request->payment_method,

            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {

            OrderItem::create([

                'order_id' => $order->id,

                'menu_id' => $item->menu_id,

                'quantity' => $item->quantity,

                'price' => $item->menu->price
            ]);
        }

        $cart->items()->delete();

        return redirect('/menu')
            ->with('success', 'Checkout berhasil');
    }
}