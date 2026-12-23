@extends('layouts.store')

@section('content')

    <div class="container py-4">

        <div class="alert alert-success">
            <h4 class="alert-heading">Order Placed Successfully!</h4>
            Your order has been created. Please complete the payment process.
        </div>

        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h5 class="mb-0">Order Information</h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <strong>Order Number:</strong>
                        <div>{{ $order->order_number }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Order Date:</strong>
                        <div>{{ $order->created_at->format('d M Y H:i') }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Customer Name:</strong>
                        <div>{{ $order->customer_name }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Phone Number:</strong>
                        <div>{{ $order->customer_phone }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Order Status:</strong>
                        <div>
                            <span class="badge bg-warning text-dark">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <strong>Payment Status:</strong>
                        <div>
                            <span class="badge bg-danger">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h5 class="mb-0">Order Items</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th class="text-end">Unit Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($order->items as $item)

                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td>{{ $item->sku }}</td>

                                    <td class="text-end">
                                        {{ $order->currency }}
                                        {{ number_format($item->unit_price, 2) }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="text-end">
                                        {{ $order->currency }}
                                        {{ number_format($item->subtotal, 2) }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="text-end">

                    <h5>
                        Total:
                        <span class="text-primary">
                            {{ $order->currency }}
                            {{ number_format($order->total, 2) }}
                        </span>
                    </h5>

                </div>

            </div>
        </div>

        <div class="alert alert-info">
            <strong>Payment Pending</strong>

            <p class="mb-0 mt-2">
                Your order has been recorded, but payment has not yet been verified.
                Please wait for the payment instructions.
            </p>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-primary">
            Continue Shopping
        </a>

        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary">
            Shopping Cart
        </a>

    </div>

@endsection