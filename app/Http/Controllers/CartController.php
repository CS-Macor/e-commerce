<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    /**
     * Display the authenticated customer's shopping cart.
     */
    public function index()
    {
        $cart = Cart::firstOrCreate([
            'user_id' => auth()->id(),
        ]);

        $cart->load('items.product');

        $subtotal = $cart->items->sum(function ($item) {
            return $item->product->price_usd * $item->quantity;
        });

        return view('cart.index', compact('cart', 'subtotal'));
    }

    /**
     * Add a product to the shopping cart.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        return DB::transaction(function () use ($validated) {

            $product = Product::where('status', true)
                ->whereKey($validated['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $cart = Cart::firstOrCreate([
                'user_id' => auth()->id(),
            ]);

            $cartItem = CartItem::where('cart_id', $cart->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            $newQuantity = ($cartItem?->quantity ?? 0)
                + $validated['quantity'];

            if ($newQuantity > $product->stock_quantity) {
                return back()->withErrors([
                    'quantity' => 'Requested quantity exceeds available stock.',
                ]);
            }

            if ($cartItem) {
                $cartItem->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                CartItem::create([
                    'cart_id' => $cart->id,
                    'product_id' => $product->id,
                    'quantity' => $newQuantity,
                ]);
            }

            return redirect()->route('cart.index')
                ->with('success', 'Product added to cart successfully.');
        });
    }

    /**
     * Update the quantity of a cart item.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cartItem = CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', auth()->id());
        })->with('product')->findOrFail($cartItem->id);

        if (!$cartItem->product->status) {
            return back()->withErrors([
                'quantity' => 'This product is currently unavailable.',
            ]);
        }

        if ($validated['quantity'] > $cartItem->product->stock_quantity) {
            return back()->withErrors([
                'quantity' => 'Requested quantity exceeds available stock.',
            ]);
        }

        $cartItem->update([
            'quantity' => $validated['quantity'],
        ]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart quantity updated successfully.');
    }

    /**
     * Remove an item from the shopping cart.
     */
    public function destroy(CartItem $cartItem)
    {
        $cartItem = CartItem::whereHas('cart', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($cartItem->id);

        $cartItem->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Product removed from cart.');
    }
}