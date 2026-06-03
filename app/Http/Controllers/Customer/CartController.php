<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Menu;

class CartController extends Controller
{
    public function index()
{
    $cart = Cart::with('items.menu')
        ->where(
            'session_id',
            session()->getId()
        )
        ->first();

    return view(
        'customer.cart',
        compact('cart')
    );
}

    public function add($id)
    {
        $menu = Menu::findOrFail($id);

        $cart = Cart::firstOrCreate([
            'session_id' => session()->getId()
        ]);

        $item = CartItem::where('cart_id', $cart->id)
            ->where('menu_id', $menu->id)
            ->first();

        if ($item) {

            $item->increment('quantity');

        } else {

            CartItem::create([
                'cart_id' => $cart->id,
                'menu_id' => $menu->id,
                'quantity' => 1
            ]);
        }

        return redirect('/cart')
            ->with('success', 'Menu berhasil ditambahkan');
    }

    public function remove($id)
    {
        CartItem::findOrFail($id)->delete();

        return back()
            ->with('success', 'Item berhasil dihapus');
    }
}