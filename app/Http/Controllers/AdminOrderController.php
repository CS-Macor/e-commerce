<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    /**
     * Display all customer orders.
     */
    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $query = Order::with('user')
            ->withCount('items')
            ->latest();

        // Search by order number, customer name, email or phone.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Filter by order status.
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status.
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Display an individual order.
     */
    public function show(Order $order)
    {
        $this->authorizeAdmin();

        $order->load(['user', 'items']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update an order's status.
     */
    public function update(Request $request, Order $order)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'processing', 'completed']),
            ],
        ]);

        // Do not complete an order before payment is verified.
        if (
            $validated['status'] === 'completed'
            && $order->payment_status !== 'paid'
        ) {
            return back()->withErrors([
                'status' => 'An order cannot be completed until payment is verified.',
            ]);
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order status updated successfully.');
    }

    /**
     * Ensure that only administrators can access these functions.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403, 'Access denied. Administrators only.');
    }
}
