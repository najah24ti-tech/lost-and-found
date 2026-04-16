<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>User Dashboard</title>

    <!-- Bootstrap (optional, keeps compatibility) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Material Symbols (icons) -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />

    <style>
        /* ===== Base ===== */
        :root{
            --sidebar-bg: #0f1724;      /* deep navy */
            --accent: #4f52ba;          /* purple accent */
            --muted: #c7cbe0;
            --panel: #f3f6ff;
        }
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
            background: var(--panel);
            color:#0b1220;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* ===== Sidebar container =====
           - collapsedWidth: small left strip
           - expandedWidth: full sidebar on hover
        */
        .app-shell { min-height:100vh; display:block; }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 88px;                 /* collapsed width */
            background: linear-gradient(180deg,var(--sidebar-bg), #111219);
            padding: 18px 12px;
            color: #fff;
            border-right: 1px solid rgba(255,255,255,0.03);
            transition: width .32s ease, box-shadow .32s;
            overflow: visible;
            z-index: 40;
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
            box-shadow: 0 6px 30px rgba(10,12,20,0.05);
        }
        /* expand on hover (desktop) */
        .sidebar:hover{ width: 260px; box-shadow: 0 12px 40px rgba(9,11,20,0.12); }

        /* header (logo + title) */
        .sb-header {
            display:flex;
            align-items:center;
            gap:12px;
            padding:6px 6px;
            margin-bottom:10px;
        }
        .sb-logo {
            width:46px;
            height:46px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow: 0 6px 18px rgba(78,115,223,0.12);
        }
        .sb-logo img{ width:100px; height:100px; object-fit:contain; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.18)); }
        .sb-title{ font-weight:700; font-size:1.02rem; opacity:0; transition:opacity .25s; white-space:nowrap; }
        .sidebar:hover .sb-title{ opacity:1; color:#fff; }

        /* section titles */
        .sb-section-title{
            display:block;
            margin-top:18px;
            margin-bottom:8px;
            color: #cbd5f7;
            font-size:.9rem;
            font-weight:600;
            padding-left:6px;
            opacity:0;
            transition:opacity .25s;
            position:relative;
        }
        .sidebar:hover .sb-section-title{ opacity:1; }

        .sb-section-title::after{
            content:"";
            position:absolute;
            right:12px;
            width:8px;height:2px;background:transparent;
        }

        /* nav items */
        .sb-nav{ list-style:none; padding:0; margin:6px 0 0; }
        .sb-nav li{ margin-bottom:6px; }
        .sb-link{
            display:flex;
            align-items:center;
            gap:14px;
            padding:10px 10px;
            color:var(--muted);
            text-decoration:none;
            border-radius:10px;
            transition: background .18s, color .18s, transform .12s;
            overflow:hidden;
            white-space:nowrap;
        }
        .sb-link .icon{
            width:36px; height:36px; flex:0 0 36px;
            display:inline-grid; place-items:center;
            background:transparent;
            border-radius:8px;
            color: #e6e9ff;
            font-size:20px;
        }
        .sb-link .label{ opacity:0; transition:opacity .18s; font-weight:600; font-size:.95rem; }
        .sidebar:hover .sb-link .label{ opacity:1; color:#eaf0ff; }

        /* active & hover */
        .sb-link:hover{ background: rgba(255,255,255,0.06); color:#fff; transform: translateY(-1px); }
        .sb-link.active{
            background: linear-gradient(90deg, rgba(79,82,186,0.12), rgba(79,82,186,0.06));
            color: #fff;
            box-shadow: inset 0 0 0 1px rgba(255,255,255,0.02);
        }
        .sb-link.active .icon{
            background: #fff;
            color: var(--sidebar-bg);
            box-shadow: 0 8px 20px rgba(79,82,186,0.14);
        }

        /* divider */
        .sb-divider{ height:1px; background: rgba(255,255,255,0.04); margin:12px 0; border-radius:2px; opacity:0; transition:opacity .25s; }
        .sidebar:hover .sb-divider{ opacity:1; }

        /* bottom user card */
        .sb-user{
            margin-top:auto;
            display:flex;
            gap:10px;
            align-items:center;
            padding:10px;
            border-radius:10px;
            background: transparent;
            transition: background .25s, transform .25s;
            overflow:hidden;
        }
        .sidebar:hover .sb-user{ background: rgba(255,255,255,0.03); }
        .sb-avatar{
            width:44px;height:44px;border-radius:10px; overflow:hidden; flex:0 0 44px;
            border:2px solid rgba(255,255,255,0.06);
        }
        .sb-avatar img{ width:100%; height:100%; object-fit:cover; display:block; }
        .sb-user .meta{ opacity:0; transition:opacity .25s; }
        .sidebar:hover .sb-user .meta{ opacity:1; color:#fff; }
        .sb-user .meta strong{ display:block; font-weight:700; font-size:.95rem; }
        .sb-user .meta span{ display:block; font-size:.8rem; color:#c9cff0; margin-top:2px; }

        /* logout button small inside user area when expanded */
        .sb-user .mini-logout{
            margin-left:auto;
            display:none;
        }
        .sidebar:hover .sb-user .mini-logout{ display:inline-block; }

        /* content area: make sure it keeps same layout (don't break other pages) */
        .main-content{
            margin-left: 88px;        /* matches collapsed width */
            transition: margin-left .32s;
            min-height:100vh;
            padding:26px;
        }
        .sidebar:hover ~ .main-content{ margin-left: 260px; }  /* matches expanded width */

        /* small screens adjustments */
        @media (max-width:900px){
            .sidebar{ position:fixed; width:72px; left:0; top:0; bottom:0;}
            .main-content{ margin-left:72px; padding:18px; }
            .sidebar:hover{ width:220px; }
            .sidebar:hover ~ .main-content{ margin-left:220px; }
            .sb-title{ font-size:.98rem; }
        }
    </style>
</head>
<body>
    <div class="app-shell">

        <!-- SIDEBAR -->
        <aside class="sidebar" aria-label="Sidebar Navigation">

            <!-- Logo / Title -->
            <div class="sb-header">
                <div class="sb-logo">
                    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo">
                </div>
                <div class="sb-title">Lost & Found</div>
            </div>

            <!-- Main Menu -->
            <div class="sb-section-title">Main Menu</div>
            <ul class="sb-nav mb-2">
                <li>
                    <a href="{{ route('user.dashboard') }}" class="sb-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">dashboard</span>
                        <span class="label">Dashboard</span>
                    </a>
                </li>
            </ul>

            <div class="sb-divider"></div>

            <!-- General -->
            <div class="sb-section-title">General</div>
            <ul class="sb-nav">
                <li>
                    <a href="{{ route('lost.create') }}" class="sb-link {{ request()->routeIs('lost.create') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">edit</span>
                        <span class="label">Form Kehilangan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('found.create') }}" class="sb-link {{ request()->routeIs('found.create') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">inventory_2</span>
                        <span class="label">Form Penemuan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('lost.index') }}" class="sb-link {{ request()->routeIs('lost.index') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">article</span>
                        <span class="label">Daftar Kehilangan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('found.index') }}" class="sb-link {{ request()->routeIs('found.index') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">search</span>
                        <span class="label">Daftar Penemuan</span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('user.notifications') }}" class="sb-link {{ request()->routeIs('user.notifications') ? 'active' : '' }}">
                        <span class="material-symbols-outlined icon">notifications</span>
                        <span class="label">Notifikasi</span>
                    </a>
                </li>
            </ul>

            <div class="sb-divider"></div>

            <!-- Account -->
            <div class="sb-section-title">Account</div>
            <ul class="sb-nav mb-2">
                <li>
        <a href="{{ route('user.settings') }}" 
           class="sb-link {{ request()->routeIs('user.settings') ? 'active' : '' }}">
            <span class="material-symbols-outlined icon">settings</span>
            <span class="label">Settings</span>
        </a>
    </li>

                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="sb-link" style="background:none;border:none;padding:8px 10px;cursor:pointer;width:100%;text-align:left;">
                            <span class="material-symbols-outlined icon">logout</span>
                            <span class="label">Logout</span>
                        </button>
                    </form>
                </li>
            </ul>

            <!-- User card (bottom) -->
            <div class="sb-user mt-3">
                <div class="sb-avatar">
                    <!-- show user avatar if exists else fallback to gravatar or logo -->
                    <img src="{{ Auth::user()->avatar 
        ? asset('storage/avatar/'.Auth::user()->avatar) 
        : asset('assets/images/avatar-placeholder.png') }}">
                </div>

                <div class="meta">
                    <strong>{{ Auth::user()->name }}</strong>
                    <span class="text-muted; padding:8px ">User Account</span>
                </div>

                <div class="mini-logout">
                    <!-- optional quick logout or small icon -->
                </div>
            </div>
        </aside>

        <!-- MAIN CONTENT (kept unchanged logic) -->
        <main class="main-content">
            @yield('content')
        </main>

    </div>
</body>
</html>
