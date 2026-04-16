<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f6;
            /* halaman terang */
            font-family: "Inter", sans-serif;
            overflow-x: hidden;
        }

        /* === SIDEBAR === */
        .sidebar {
            width: 70px;
            /* awal: kecil */
            min-height: 100vh;
            background: linear-gradient(180deg, #1a1446, #130e33);
            padding: 22px 14px;
            color: #e4e4e7;
            display: flex;
            flex-direction: column;
            border-right: 1px solid rgba(255, 255, 255, 0.07);
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.25);
            transition: width 0.35s ease;
            position: relative;
            z-index: 50;
            overflow: hidden;
        }

        /* Saat di-hover → expand */
        .sidebar:hover {
            width: 260px;
        }

        /* Header */
        .sidebar-header {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 28px;
            color: white;
            opacity: 0;
            transform: translateX(-10px);
            transition: 0.3s ease;
            white-space: nowrap;
        }

        /* Header muncul saat hover */
        .sidebar:hover .sidebar-header {
            opacity: 1;
            transform: translateX(0);
        }

        .menu-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        /* Menu item */
        .menu-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 12px 14px;
            border-radius: 10px;
            text-decoration: none;
            color: #c7c8ff;
            font-size: 15px;
            font-weight: 500;
            transition: 0.25s ease;
            white-space: nowrap;
        }

        .menu-item:hover {
            background: rgba(140, 100, 255, 0.22);
            color: #fff;
            transform: translateX(5px);
        }

        .menu-item i {
            font-size: 20px;
        }

        /* Text menu disembunyikan saat collapse */
        .menu-text {
            opacity: 0;
            transition: 0.25s ease;
            transform: translateX(-10px);
        }

        /* Muncul saat hover */
        .sidebar:hover .menu-text {
            opacity: 1;
            transform: translateX(0);
        }

        /* Active state */
        .menu-item.active {
            background: linear-gradient(90deg, #6d28d9, #8b5cf6);
            color: white;
            box-shadow: 0 0 18px rgba(145, 90, 255, 0.45);
        }

        /* Logout button */
        .logout-btn {
            border-radius: 10px;
            padding: 10px;
            background: #ef4444;
            border: none;
            transition: 0.25s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 14px rgba(239, 68, 68, 0.4);
        }

        /* Di bagian bawah */
        .sidebar-bottom {
            margin-top: auto;
        }
    </style>
</head>

<body>

    <div class="d-flex">

        <nav class="sidebar">

            <div class="sidebar-header">
                Admin Panel
            </div>

            <div class="menu-group">

                <a href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span class="menu-text">Dashboard</span>
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="menu-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span class="menu-text">Manajemen Akun</span>
                </a>

                <a href="{{ route('admin.losts.index') }}"
                    class="menu-item {{ request()->routeIs('admin.losts.*') ? 'active' : '' }}">
                    <i class="bi bi-exclamation-triangle"></i>
                    <span class="menu-text">Daftar Kehilangan</span>
                </a>

                <a href="{{ route('admin.profile.index') }}"
                    class="menu-item {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-circle"></i>
                    <span class="menu-text">Profile Admin</span>
                </a>

                <a href="{{ route('admin.notification.index') }}"
                    class="menu-item {{ request()->routeIs('admin.notification.*') ? 'active' : '' }}">
                    <i class="bi bi-bell"></i>
                    <span class="menu-text">Notifikasi</span>
                </a>

            </div>

            <div class="sidebar-bottom mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn logout-btn w-100">
                        <i class="bi bi-box-arrow-right"></i>
                        <span class="menu-text ms-1">Logout</span>
                    </button>
                </form>
            </div>

        </nav>

        <main class="flex-grow-1 p-4">
            @yield('content')
        </main>

    </div>

</body>

</html>
