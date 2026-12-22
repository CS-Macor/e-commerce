<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Product Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <div class="container-fluid p-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1>Product Management</h1>
                <p class="text-muted mb-0">Manage your store products.</p>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    Dashboard
                </a>

                <a href="{{ route('cart.index') }}" class="btn btn-success">
                    Shopping Cart
                </a>

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('products.create') }}" class="btn btn-primary">
                        + Add Product
                    </a>
                @endif
            </div>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Error Messages --}}
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- Product Table --}}
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>No.</th>
                                <th>Image</th>
                                <th>Product Name</th>
                                <th>SKU</th>
                                <th>Category</th>
                                <th>Price (USD)</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Shopping Cart</th>

                                @if(auth()->user()->isAdmin())
                                    <th>Admin Actions</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($products as $product)
                                <tr>

                                    <td>{{ $products->firstItem() + $loop->index }}</td>

                                    {{-- Product Image --}}
                                    <td>
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}"
                                                width="70" height="70" style="object-fit: cover;" class="rounded border">
                                        @else
                                            <span class="text-muted">No image</span>
                                        @endif
                                    </td>

                                    <td>{{ $product->name }}</td>

                                    <td>{{ $product->sku }}</td>

                                    <td>{{ $product->category?->category ?? 'N/A' }}</td>

                                    <td>
                                        ${{ number_format((float) $product->price_usd, 2) }}
                                    </td>

                                    <td>{{ $product->stock_quantity }}</td>

                                    {{-- Product Status --}}
                                    <td>
                                        @if($product->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Inactive</span>
                                        @endif
                                    </td>

                                    {{-- Add to Cart --}}
                                    <td>
                                        @if($product->status && $product->stock_quantity > 0)

                                            <form action="{{ route('cart.store') }}" method="POST" class="d-flex gap-2">
                                                @csrf

                                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                                <input type="number" name="quantity" class="form-control form-control-sm"
                                                    value="1" min="1" max="{{ $product->stock_quantity }}" style="width: 75px;"
                                                    required>

                                                <button type="submit" class="btn btn-primary btn-sm">
                                                    Add
                                                </button>
                                            </form>

                                        @elseif(!$product->status)

                                            <span class="badge bg-secondary">
                                                Unavailable
                                            </span>

                                        @else

                                            <span class="badge bg-danger">
                                                Out of Stock
                                            </span>

                                        @endif
                                    </td>

                                    {{-- Admin Actions --}}
                                    @if(auth()->user()->isAdmin())
                                        <td>
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                                class="d-inline" onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    @endif

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="{{ auth()->user()->isAdmin() ? 10 : 9 }}"
                                        class="text-center text-muted py-4">
                                        No products found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>
                </div>

                {{ $products->links() }}

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>