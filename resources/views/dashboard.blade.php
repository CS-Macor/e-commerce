<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Commerce Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
        <div class="container-fluid px-4">

            <a class="navbar-brand fw-bold fs-3" href="{{ route('dashboard') }}">
                E-Commerce
            </a>

            <div class="d-flex align-items-center gap-3">

                <span class="text-white">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-danger">
                        Logout
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="container-fluid p-4">

        <div class="mb-4">
            <h1 class="fw-bold">Main Dashboard</h1>

            <p class="text-muted fs-5">
                Welcome to your E-Commerce Management System.
                Select a module below to continue.
            </p>
        </div>

        <!-- Dashboard Modules -->
        <div class="row g-4">

            <!-- Categories -->
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-primary">Categories</h2>

                        <p class="text-muted">
                            Manage product categories.
                        </p>

                        <a href="{{ route('categories.index') }}" class="btn btn-primary w-100">
                            Manage Categories
                        </a>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-success">Products</h2>

                        <p class="text-muted">
                            View and manage products.
                        </p>

                        <a href="{{ url('/products') }}" class="btn btn-success w-100">
                            Manage Products
                        </a>
                    </div>
                </div>
            </div>

            <!-- Shopping Cart -->
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-warning">Shopping Cart</h2>

                        <p class="text-muted">
                            View your shopping cart.
                        </p>

                        <a href="{{ url('/cart') }}" class="btn btn-warning w-100">
                            Go to Cart
                        </a>
                    </div>
                </div>
            </div>

            <!-- Payments -->
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-danger">Payments</h2>

                        <p class="text-muted">
                            View payment information.
                        </p>

                        <a href="{{ url('/payments') }}" class="btn btn-danger w-100">
                            Manage Payments
                        </a>
                    </div>
                </div>
            </div>

        </div>

        <!-- Additional Modules -->
        <div class="row g-4 mt-2">

            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-info">Orders</h2>

                        <p class="text-muted">
                            View customer orders.
                        </p>

                        <a href="{{ url('/orders') }}" class="btn btn-info w-100 text-white">
                            Manage Orders
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body text-center p-4">
                        <h2 class="text-secondary">Profile</h2>

                        <p class="text-muted">
                            Manage your account.
                        </p>

                        <a href="{{ route('profile.edit') }}" class="btn btn-secondary w-100">
                            My Profile
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Footer -->
    <footer class="text-center text-muted py-4">
        © {{ date('Y') }} E-Commerce Platform. All Rights Reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js">
    </script>

</body>

</html>