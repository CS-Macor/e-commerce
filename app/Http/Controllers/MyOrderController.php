<?php

namespace App\Http\Controllers;

use App\Models\Order;

class MyOrderController extends Controller
{
    /**
     * Display the authenticated customer's orders.
     */
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}
