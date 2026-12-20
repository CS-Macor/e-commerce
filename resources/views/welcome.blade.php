<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Commerce Platform</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: #f8f9fa;
        }

        .welcome-section {
            min-height: 85vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .welcome-title {
            color: #8b0000;
            font-size: clamp(2.5rem, 6vw, 5rem);
            font-weight: 800;
        }

        .auth-buttons {
            position: absolute;
            top: 25px;
            right: 35px;
        }
    </style>
</head>

<body>

    <!-- Navigation -->
    <nav class="navbar bg-white shadow-sm px-4 py-3">
        <a class="navbar-brand fw-bold fs-3" href="{{ route('home') }}">
            E-Commerce
        </a>

        <div class="auth-buttons d-flex gap-2">

            @guest
                <a href="{{ route('login') }}" class="btn btn-outline-primary px-4">
                    Login
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary px-4">
                        Register
                    </a>
                @endif
            @endguest

            @auth
                <span class="align-self-center me-2">
                    Welcome, {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="btn btn-danger px-4">
                        Logout
                    </button>
                </form>
            @endauth

        </div>
    </nav>

    <!-- Main Content -->
    <main class="container welcome-section">
        <div>
            <h1 class="welcome-title">
                Welcome to Our E-Commerce Platform!
            </h1>

            <p class="fs-4 text-secondary mt-4">
                Discover products and enjoy your online shopping experience.
            </p>

            @auth
                <a href="{{ route('categories.index') }}" class="btn btn-success btn-lg mt-4 px-5">
                    Go to Dashboard
                </a>
            @endauth

            @guest
                <div class="mt-4">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg px-5 me-2">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-5">
                        Register
                    </a>

                    <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg">
                        Go to Dashboard
                    </a>
                </div>
            @endguest
        </div>
    </main>

    <footer class="text-center text-secondary py-3">
        &copy; {{ date('Y') }} E-Commerce Platform. All rights reserved.
    </footer>

</body>

</html>