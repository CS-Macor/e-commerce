@extends('layouts.store')

@section('content')

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin - Order Details</h2>

            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">
                Back to Orders
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Order Information -->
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
                        <strong>Email:</strong>
                        <div>{{ $order->customer_email ?? 'N/A' }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Phone:</strong>
                        <div>{{ $order->customer_phone }}</div>
                    </div>

                    <div class="col-md-6">
                        <strong>Shipping Address:</strong>
                        <div>{{ $order->shipping_address ?? 'N/A' }}</div>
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

        <!-- Order Items -->
        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h5 class="mb-0">Purchased Products</h5>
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

        <!-- Update Order Status -->
        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h5 class="mb-0">Update Order Status</h5>
            </div>

            <div class="card-body">

                <form method="POST" action="{{ route('admin.orders.update', $order) }}">

                    @csrf
                    @method('PATCH')

                    <div class="row align-items-end">

                        <div class="col-md-6">

                            <label class="form-label">Order Status</label>

                            <select name="status" class="form-select" required>

                                <option value="pending" @selected($order->status === 'pending')>
                                    Pending
                                </option>

                                <option value="processing" @selected($order->status === 'processing')>
                                    Processing
                                </option>

                                <option value="completed" @selected($order->status === 'completed')>
                                    Completed
                                </option>

                            </select>

                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                Update Status
                            </button>
                        </div>

                    </div>

                </form>

                <div class="alert alert-info mt-3 mb-0">
                    An order cannot be marked Completed until its payment
                    has been verified.
                </div>

            </div>
        </div>

    </div>

@endsection