<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $cart = Cart::where('user_id', auth()->id())
            ->with('items.product')
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your shopping cart is empty.');
        }

        $subtotal = 0;

        foreach ($cart->items as $item) {
            if (!$item->product || !$item->product->status) {
                continue;
            }

            $subtotal += $item->product->price_usd * $item->quantity;
        }

        return view('checkout.index', compact('cart', 'subtotal'));
    }

    /**
     * Create an order from the customer's cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:30'],
            'shipping_address' => ['nullable', 'string'],
            'currency' => ['required', 'in:USD'],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $cart = Cart::where('user_id', auth()->id())
                ->lockForUpdate()
                ->first();

            if (!$cart) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            $cart->load('items.product');

            if ($cart->items->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => 'Your shopping cart is empty.',
                ]);
            }

            $subtotal = 0;
            $orderItems = [];

            foreach ($cart->items as $item) {

                $product = \App\Models\Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || !$product->status) {
                    throw ValidationException::withMessages([
                        'cart' => 'A product in your cart is unavailable.',
                    ]);
                }

                if ($item->quantity > $product->stock_quantity) {
                    throw ValidationException::withMessages([
                        'cart' => "Insufficient stock for {$product->name}.",
                    ]);
                }

                $unitPrice = (float) $product->price_usd;
                $itemSubtotal = $unitPrice * $item->quantity;

                $subtotal += $itemSubtotal;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'unit_price' => $unitPrice,
                    'quantity' => $item->quantity,
                    'subtotal' => $itemSubtotal,
                ];

                // Deduct stock inside the same database transaction.
                $product->decrement('stock_quantity', $item->quantity);
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8)),
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'currency' => 'USD',
                'exchange_rate' => null,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => $validated['shipping_address'] ?? null,
            ]);

            $order->items()->createMany($orderItems);

            // Clear the cart only after the order has been created.
            $cart->items()->delete();

            return $order;
        });

        return redirect()
            ->route('orders.show', $order)
            ->with('success', 'Your order has been placed successfully.');
    }
}
