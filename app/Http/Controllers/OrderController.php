<?php

namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display the customer's order confirmation.
     */
    public function show(Order $order)
    {
        // Customers can only view their own orders.
        $order = Order::where('user_id', auth()->id())
            ->with('items')
            ->findOrFail($order->id);

        return view('orders.show', compact('order'));
    }
}
