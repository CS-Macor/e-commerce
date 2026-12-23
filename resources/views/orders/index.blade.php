@extends('layouts.store')

@section('content')

    <div class="container py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>My Orders</h2>

            <a href="{{ route('products.index') }}" class="btn btn-primary">
                Continue Shopping
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($orders->isEmpty())

            <div class="alert alert-info">
                You have not placed any orders yet.
            </div>

        @else

            <div class="card shadow-sm">

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>Order Number</th>
                                    <th>Order Date</th>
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
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">
                                                View Details
                                            </a>
                                        </td>
                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                    {{ $orders->links() }}

                </div>

            </div>

        @endif

    </div>

@endsection