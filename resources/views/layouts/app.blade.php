<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Lost And Found' }}</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Inter", sans-serif;
            background-color: #f9fafb;
        }

        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.75);
        }

        footer {
            padding: 25px 0;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .navbar-brand img {
            transition: 0.3s;
        }

        .navbar-brand img:hover {
            transform: scale(1.08);
        }
    </style>

    @stack('styles')
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ url('/') }}">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo"
                    style="height:55px; width:auto; border-radius:6px;">
                Lost And Found
            </a>

            <div class="ms-auto">

                {{-- Jika user BELUM login --}}
                @guest
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                            Login
                        </a>
                    @else
                        <a href="{{ url('/login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                            Login
                        </a>
                    @endif
                @endguest

                {{-- Jika user SUDAH login --}}
                @auth
                    @php
                        // Pilih route dashboard yang tersedia
                        if (Route::has('dashboard')) {
                            $dash = route('dashboard');
                        } elseif (Route::has('user.dashboard')) {
                            $dash = route('user.dashboard');
                        } elseif (Route::has('admin.dashboard')) {
                            $dash = route('admin.dashboard');
                        } else {
                            $dash = route('landing');
                        }
                    @endphp

                    <a href="{{ $dash }}" class="btn btn-primary rounded-pill px-4 fw-semibold ms-2">
                        Dashboard
                    </a>
                @endauth

            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <footer class="text-center mt-5">
        © {{ date('Y') }} Lost And Found — All rights reserved.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>

</html>
