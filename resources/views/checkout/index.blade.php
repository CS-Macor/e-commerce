@extends('layouts.store')

@section('content')

    <div class="container py-4">

        <h2 class="mb-4">Checkout</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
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

        <div class="row g-4">

            <!-- Customer Information -->
            <div class="col-md-7">

                <div class="card shadow-sm">
                    <div class="card-header">
                        <h5 class="mb-0">Customer Information</h5>
                    </div>

                    <div class="card-body">

                        <form method="POST" action="{{ route('checkout.store') }}">

                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="customer_name" class="form-control"
                                    value="{{ old('customer_name', auth()->user()->name) }}" maxlength="150" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="customer_email" class="form-control"
                                    value="{{ old('customer_email', auth()->user()->email) }}" maxlength="150">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="customer_phone" class="form-control"
                                    value="{{ old('customer_phone') }}" maxlength="30" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Shipping Address</label>
                                <textarea name="shipping_address" class="form-control"
                                    rows="3">{{ old('shipping_address') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Payment Currency</label>
                                <select name="currency" class="form-select" required>
                                    <option value="USD" selected>USD - US Dollar</option>
                                </select>
                                <small class="text-muted">
                                    KHR payment will be available after exchange-rate configuration.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Place Order
                            </button>

                        </form>

                    </div>
                </div>

            </div>

            <!-- Order Summary -->
            <div class="col-md-5">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>

                    <div class="card-body">

                        @foreach ($cart->items as $item)

                            @if ($item->product && $item->product->status)

                                            <div class="d-flex justify-content-between mb-3">

                                                <div>
                                                    <strong>{{ $item->product->name }}</strong>
                                                    <div class="text-muted small">
                                                        Quantity: {{ $item->quantity }}
                                                    </div>
                                                </div>

                                                <div>
                                                    ${{ number_format(
                                    $item->product->price_usd * $item->quantity,
                                    2
                                ) }}
                                                </div>

                                            </div>

                            @endif

                        @endforeach

                        <hr>

                        <div class="d-flex justify-content-between">
                            <strong>Subtotal</strong>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="d-flex justify-content-between mt-2">
                            <strong>Total</strong>
                            <strong class="text-primary">
                                ${{ number_format($subtotal, 2) }}
                            </strong>
                        </div>

                        <div class="alert alert-info mt-3 mb-0 small">
                            Your order will be created with payment status
                            <strong>Unpaid</strong>. Payment instructions will
                            follow in the next stage.
                        </div>

                    </div>
                </div>

                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100 mt-3">
                    Back to Shopping Cart
                </a>

            </div>

        </div>

    </div>

@endsection