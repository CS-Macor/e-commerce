@extends('layouts.store')

@section('content')
    <div class="container py-4">

        <h2 class="mb-4">Shopping Cart</h2>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($cart->items->isEmpty())

            <div class="alert alert-info">
                Your shopping cart is empty.
            </div>

            <a href="{{ route('products.index') }}" class="btn btn-primary">
                Continue Shopping
            </a>

        @else

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Unit Price</th>
                            <th width="150">Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($cart->items as $item)

                                    <tr>
                                        <td>
                                            @if ($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}"
                                                    width="65" height="65" style="object-fit: cover;">
                                            @else
                                                <span class="text-muted">
                                                    No image
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $item->product->name }}
                                        </td>

                                        <td>
                                            {{ $item->product->sku }}
                                        </td>

                                        <td>
                                            ${{ number_format($item->product->price_usd, 2) }}
                                        </td>

                                        <td>
                                            <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <div class="input-group">
                                                    <input type="number" name="quantity" class="form-control" value="{{ $item->quantity }}"
                                                        min="1" max="{{ $item->product->stock_quantity }}" required>

                                                    <button type="submit" class="btn btn-outline-primary" title="Update quantity">
                                                        Update
                                                    </button>
                                                </div>
                                            </form>
                                        </td>

                                        <td>
                                            ${{ number_format(
                                $item->product->price_usd * $item->quantity,
                                2
                            ) }}
                                        </td>

                                        <td>
                                            <form action="{{ route('cart.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Remove this product from your cart?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="5" class="text-end">
                                Cart Total:
                            </th>

                            <th colspan="2">
                                ${{ number_format($subtotal, 2) }}
                            </th>
                        </tr>
                    </tfoot>

                </table>
            </div>

            <div class="d-flex justify-content-between mt-4">

                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">
                    Continue Shopping
                </a>

                {{-- <button type="button" class="btn btn-success" disabled
                    title="Checkout will be implemented in the next stage">
                    Proceed to Checkout
                </button> --}}

                <a href="{{ route('checkout.index') }}" class="btn btn-success">
                    Proceed to Checkout
                </a>
            </div>

        @endif

    </div>
@endsection