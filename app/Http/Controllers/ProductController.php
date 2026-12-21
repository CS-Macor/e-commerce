<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /**
     * Check whether the authenticated user is an administrator.
     */
    private function authorizeAdmin(): void
    {
        abort_unless(
            auth()->user()?->role?->role === 'admin',
            403,
            'This action is only available to administrators.'
        );
    }

    /**
     * Display all products.
     * Both admin and normal users can view.
     */
    public function index()
    {
        $products = Product::with('category')
            ->latest()
            ->paginate(10);

        return view('products.index', compact('products'));
    }

    /**
     * Show the form for creating a product.
     * Admin only.
     */
    public function create()
    {
        $this->authorizeAdmin();

        $categories = Category::where('status', true)
            ->orderBy('category')
            ->get();

        return view('products.create', compact('categories'));
    }

    /**
     * Save a new product.
     * Admin only.
     */
    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', 'unique:products,sku'],
            'description' => ['nullable', 'string'],
            'price_usd' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display a specific product.
     */
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    /**
     * Show the edit form.
     * Admin only.
     */
    public function edit(Product $product)
    {
        $this->authorizeAdmin();

        $categories = Category::where('status', true)
            ->orderBy('category')
            ->get();

        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update an existing product.
     * Admin only.
     */
    public function update(Request $request, Product $product)
    {
        $this->authorizeAdmin();

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('products', 'sku')->ignore($product->id),
            ],
            'description' => ['nullable', 'string'],
            'price_usd' => ['required', 'numeric', 'min:0'],
            'stock_quantity' => ['required', 'integer', 'min:0'],
            'status' => ['required', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('image')) {

            // Delete the previous image if it exists.
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            // Store the new image.
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete a product.
     * Admin only.
     */
    public function destroy(Product $product)
    {
        $this->authorizeAdmin();

        // Delete the product image if it exists.
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
