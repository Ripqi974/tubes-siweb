<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;

class InvoiceController extends Controller
{
    public function download($id)
    {
        $order = Order::with('items.menu')
            ->findOrFail($id);

        return view(
            'customer.invoice',
            compact('order')
        );
    }
}