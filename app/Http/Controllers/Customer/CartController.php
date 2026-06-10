<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
    if (!session('table_number')) {

        return redirect('/choose-table')
            ->with(
                'error',
                'Silakan scan QR meja terlebih dahulu'
            );
    }

    $menu = Menu::findOrFail($id);

    $cart = Cart::firstOrCreate([
        'session_id' => session()->getId()
    ]);

    $item = CartItem::where(
        'cart_id',
        $cart->id
    )
    ->where(
        'menu_id',
        $menu->id
    )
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

    return redirect('/menu')
        ->with(
            'success',
            'Menu berhasil ditambahkan ke keranjang'
        );
}

    public function remove($id)
    {
        $item = CartItem::findOrFail($id);

        $item->delete();

        return back()
            ->with(
                'success',
                'Item berhasil dihapus'
            );
    }
}