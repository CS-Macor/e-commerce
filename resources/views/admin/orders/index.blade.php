@extends('layouts.store')

@section('content')

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Admin - Order Management</h2>

            <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                Back to Products
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Search and Filters -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <form method="GET" action="{{ route('admin.orders.index') }}">

                    <div class="row g-3">

                        <div class="col-md-4">
                            <label class="form-label">Search Orders</label>
                            <input type="text" name="search" class="form-control"
                                placeholder="Order number, customer, email or phone" value="{{ request('search') }}">
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Order Status</label>
                            <select name="status" class="form-select">
                                <option value="">All Statuses</option>
                                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                                <option value="processing" @selected(request('status') === 'processing')>Processing</option>
                                <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                                <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Payment Status</label>
                            <select name="payment_status" class="form-select">
                                <option value="">All Payments</option>
                                <option value="unpaid" @selected(request('payment_status') === 'unpaid')>Unpaid</option>
                                <option value="pending_verification"
                                    @selected(request('payment_status') === 'pending_verification')>Pending Verification
                                </option>
                                <option value="paid" @selected(request('payment_status') === 'paid')>Paid</option>
                                <option value="failed" @selected(request('payment_status') === 'failed')>Failed</option>
                            </select>
                        </div>

                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                Search
                            </button>
                        </div>

                    </div>

                    <div class="mt-3">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                            Clear Filters
                        </a>
                    </div>

                </form>

            </div>
        </div>

        <!-- Orders Table -->
        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">Customer Orders</h5>
            </div>

            <div class="card-body">

                @if ($orders->isEmpty())

                    <div class="alert alert-info mb-0">
                        No orders found.
                    </div>

                @else

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Order Number</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Items</th>
                                    <th>Total</th>
                                    <th>Order Status</th>
                                    <th>Payment Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($orders as $order)

                                    <tr>
                                        <td>{{ $order->order_number }}</td>

                                        <td>
                                            {{ $order->customer_name }}
                                            <div class="small text-muted">
                                                {{ $order->customer_email }}
                                            </div>
                                        </td>

                                        <td>{{ $order->customer_phone }}</td>

                                        <td>
                                            {{ $order->created_at->format('d M Y') }}
                                        </td>

                                        <td class="text-center">
                                            {{ $order->items_count }}
                                        </td>

                                        <td>
                                            {{ $order->currency }}
                                            {{ number_format($order->total, 2) }}
                                        </td>

                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-danger">
                                                {{ ucfirst($order->payment_status) }}
                                            </span>
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                                View Details
                                            </a>
                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    {{ $orders->links() }}

                @endif

            </div>

        </div>

    </div>

@endsection