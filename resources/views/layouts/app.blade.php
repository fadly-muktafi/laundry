<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name','Laundry App') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        :root {
            --primary-color: #3B82F6; /* Blue 500 */
            --primary-dark: #2563EB; /* Blue 600 */
            --primary-light: #BFDBFE; /* Blue 200 */
            --primary-very-light: #EFF6FF; /* Blue 50 */
            --text-dark: #1F2937; /* Gray 800 */
            --text-medium: #4B5563; /* Gray 600 */
            --text-light: #6B7280; /* Gray 500 */
            --text-lighter: #9CA3AF; /* Gray 400 */
            --bg-light: #F9FAFB; /* Gray 50 */
            --border-color: #E5E7EB; /* Gray 200 */
            --card-bg: #FFFFFF;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --border-radius: 0.5rem; /* 8px */
            --border-radius-lg: 0.75rem; /* 12px */
            --transition: all 0.2s ease-in-out;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg-light);
            color: var(--text-medium);
            font-size: 0.9rem;
            font-weight: 400;
        }

        .navbar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            box-shadow: var(--shadow);
            padding: 0.75rem 1.5rem;
            height: 70px;
            z-index: 1030;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--text-dark) !important;
        }

        .navbar-brand .logo-icon {
            font-size: 1.75rem;
            color: var(--primary-color);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-very-light);
            color: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
        }

        .sidebar {
            background-color: var(--card-bg);
            border-right: 1px solid var(--border-color);
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 70px; /* Navbar height */
            z-index: 1020;
            transition: transform 0.3s ease;
        }

        .sidebar-header {
            padding: 1rem 1.5rem;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--text-lighter);
            letter-spacing: 0.05em;
        }

        .sidebar .nav-link {
            color: var(--text-medium);
            padding: 0.8rem 1.5rem;
            margin: 0.1rem 0;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 1rem;
            border-left: 4px solid transparent;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-lighter);
            transition: var(--transition);
        }

        .sidebar .nav-link:hover {
            color: var(--text-dark);
            background-color: var(--bg-light);
        }
        .sidebar .nav-link:hover i {
            color: var(--text-light);
        }

        .sidebar .nav-link.active {
            color: var(--primary-dark);
            background-color: var(--primary-very-light);
            border-left-color: var(--primary-color);
            font-weight: 600;
        }
        .sidebar .nav-link.active i {
            color: var(--primary-color);
        }

        .main-content-wrapper {
            margin-left: 260px;
            padding: 2.5rem;
            padding-top: calc(70px + 2.5rem);
            width: calc(100% - 260px);
        }

        .page-header { margin-bottom: 2.5rem; }
        .page-title { font-size: 1.75rem; font-weight: 700; color: var(--text-dark); }
        .page-subtitle { font-size: 1rem; color: var(--text-light); }

        .card {
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-lg);
            box-shadow: var(--shadow-sm);
        }
        
        .btn {
            border-radius: var(--border-radius);
            font-weight: 600;
            padding: 0.5rem 1.25rem;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .btn-sm {
             padding: 0.25rem 0.75rem;
             font-size: 0.8rem;
        }

        .form-control, .form-select {
            border-radius: var(--border-radius);
            border-color: var(--border-color);
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-very-light);
        }
        .form-label { font-weight: 600; color: var(--text-dark); margin-bottom: 0.5rem; }

        .table { border-color: var(--border-color); }
        .table thead { color: var(--text-light); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.025em; }
        .table th { font-weight: 600; }
        .table-hover tbody tr:hover { background-color: var(--bg-light); }
        .table td, .table th { vertical-align: middle; }
        .table td { color: var(--text-medium); }

        .alert { border-radius: var(--border-radius); border-width: 0 0 0 4px; font-size: 0.9rem; }
        .alert-success { background-color: #F0FDF4; border-color: #22C55E; color: #15803D; }
        .alert-danger { background-color: #FEF2F2; border-color: #EF4444; color: #B91C1C; }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.4);
            z-index: 1035;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease;
        }

        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); z-index: 1040; }
            .sidebar.active { transform: translateX(0); }
            .sidebar.active ~ .sidebar-overlay { opacity: 1; visibility: visible; }
            .main-content-wrapper { margin-left: 0; width: 100%; padding: 1.5rem; padding-top: calc(70px + 1.5rem); }
            .navbar-toggler { display: block !important; }
        }

        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border-color); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--text-lighter); }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar fixed-top">
        <button class="navbar-toggler d-lg-none border-0" type="button" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        
        <a class="navbar-brand ms-2 ms-lg-0" href="{{ url('/dashboard') }}">
            <span class="logo-icon">🧺</span>
            <span class="d-none d-lg-inline">Laundry Premium</span>
        </a>

        <div class="ms-auto">
            @auth
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center gap-2 dropdown-toggle text-decoration-none" data-bs-toggle="dropdown">
                    <div class="user-avatar">
                        {{ substr(auth()->user()->nama, 0, 1) }}
                    </div>
                    <div class="d-none d-md-block">
                        <div class="fw-bold text-dark">{{ auth()->user()->nama }}</div>
                        <small class="text-muted">{{ auth()->user()->role }}</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 mt-2">
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt fa-fw me-2"></i>Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth
        </div>
    </nav>

    <div class="d-flex">
        <div class="sidebar" id="sidebar">
            <ul class="nav flex-column pt-3">
                <li class="nav-item">
                    <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="sidebar-header mt-3">Manajemen</li>
                @if(in_array(Auth::user()->role, ['admin']))
                <li class="nav-item">
                    <a href="{{ route('outlets.index') }}" class="nav-link {{ request()->routeIs('outlets.*') ? 'active' : '' }}">
                        <i class="fas fa-store-alt"></i> Outlet
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                <li class="nav-item">
                    <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Member
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['admin']))
                <li class="nav-item">
                    <a href="{{ route('pakets.index') }}" class="nav-link {{ request()->routeIs('pakets.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Paket
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['admin']))
                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                        <i class="fas fa-user-cog"></i> User
                    </a>
                </li>
                @endif
                <li class="sidebar-header mt-3">Layanan</li>
                @if(in_array(Auth::user()->role, ['admin', 'kasir']))
                <li class="nav-item">
                    <a href="{{ route('transaksis.index') }}" class="nav-link {{ request()->routeIs('transaksis.*') ? 'active' : '' }}">
                        <i class="fas fa-exchange-alt"></i> Transaksi
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['admin', 'kasir', 'owner']))
                <li class="nav-item">
                    <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt"></i> Laporan
                    </a>
                </li>
                @endif
                @if(in_array(Auth::user()->role, ['admin']))
                <li class="sidebar-header mt-3">Sistem</li>
                <li class="nav-item">
                    <a href="{{ url('/activity-logs') }}" class="nav-link {{ request()->is('activity-logs') ? 'active' : '' }}">
                        <i class="fas fa-history"></i> Activity Log
                    </a>
                </li>
                @endif
            </ul>
        </div>
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <main class="main-content-wrapper">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            
            function toggleSidebar() {
                sidebar.classList.toggle('active');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', toggleSidebar);
            }
            if(sidebarOverlay) {
                sidebarOverlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>