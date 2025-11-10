<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ClientHQ Dashboard')</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #111827;
            transition: all 0.3s ease-in-out;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .sidebar .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .sidebar .logo img {
            width: 160px;
            height: auto;
            object-fit: contain;
            filter: brightness(100%) contrast(110%);
            image-rendering: -webkit-optimize-contrast;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            font-weight: 500;
            border-radius: 6px;
            margin-bottom: 6px;
            padding: 10px 15px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: #fff !important;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            width: calc(100% - 260px);
            transition: all 0.3s ease-in-out;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 900;
        }

        .topbar .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 22px;
            color: #111827;
        }

        .logout-btn {
            border: none;
            background: none;
            color: #dc3545;
            font-weight: 500;
            cursor: pointer;
        }

        .logout-btn:hover {
            text-decoration: underline;
        }

        /* Responsive Sidebar */
        @media (max-width: 992px) {
            .sidebar {
                left: -260px;
            }

            .sidebar.active {
                left: 0;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
            }

            .topbar .menu-toggle {
                display: block;
            }

            body.sidebar-open {
                overflow: hidden;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo mb-2">
            <a href="/dashboard">
                <img src="{{ asset('uploads/Client HQ Logo.png') }}" alt="ClientHQ Logo">
            </a>
        </div>

        <ul class="nav flex-column px-3">
            <li class="nav-item">
                <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/clients') }}" class="nav-link {{ request()->is('clients') ? 'active' : '' }}">
                    <i class="fa-solid fa-users me-2"></i> Clients
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/services') }}" class="nav-link {{ request()->is('services') ? 'active' : '' }}">
                    <i class="fa-solid fa-briefcase me-2"></i> Services
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ url('/reminders') }}" class="nav-link {{ request()->is('reminders') ? 'active' : '' }}">
                    <i class="fa-solid fa-clock me-2"></i> Reminders
                </a>
            </li>

            @if(auth()->user()->role === 'superadmin')
            <hr class="border-secondary">
            <li class="nav-item">
                <a href="{{ url('/superadmin/dashboard') }}" class="nav-link {{ request()->is('superadmin*') ? 'active' : '' }}">
                    <i class="fa-solid fa-crown me-2"></i> Super Admin
                </a>
            </li>
            @endif
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar mb-4 shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fa-solid fa-bars"></i>
                </button>
                <div>
                    <span class="fw-semibold">Welcome, {{ Auth::user()->name }}</span>
                    @if(auth()->user()->role)
                        <span class="badge bg-primary ms-2 text-capitalize">{{ str_replace('_', ' ', auth()->user()->role) }}</span>
                    @endif
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Logout
                </button>
            </form>
        </div>

        <!-- Page Content -->
        <main class="px-2 px-md-4">
            @yield('content')
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const toggle = document.getElementById('menuToggle');
        toggle.addEventListener('click', () => {
            sidebar.classList.toggle('active');
            document.body.classList.toggle('sidebar-open');
        });
    </script>
</body>
</html>
