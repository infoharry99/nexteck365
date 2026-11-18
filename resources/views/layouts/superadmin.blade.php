<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Platform Management') - Nexteck365 Super Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4f46e5;
            --primary-dark: #3730a3;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            color: #1e293b;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            transition: all 0.3s;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-item-header {
            padding: 1rem 1.5rem 0.35rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            font-weight: 700;
        }
        .nav-link {
            color: #94a3b8;
            padding: 0.65rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            font-size: 0.9rem;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.04);
        }
        .nav-link.active {
            color: #fff;
            background: rgba(79, 70, 229, 0.15);
            border-left-color: #6366f1;
            font-weight: 600;
        }
        .top-navbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 2rem;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.75rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .stat-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="bg-primary rounded-3 p-2 text-white">
                <i class="bi bi-shield-lock-fill fs-5"></i>
            </div>
            <div>
                <h6 class="mb-0 fw-bold text-white">Nexteck365</h6>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle small" style="font-size: 0.65rem;">SUPER ADMIN</span>
            </div>
        </div>

        <nav class="mt-3">
            <div class="nav-item-header">Platform Intelligence</div>
            <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Global Dashboard
            </a>

            <div class="nav-item-header">Tenant Management</div>
            <a href="{{ route('superadmin.businesses.index') }}" class="nav-link {{ request()->routeIs('superadmin.businesses.index') || request()->routeIs('superadmin.businesses.show') ? 'active' : '' }}">
                <i class="bi bi-buildings"></i> Registered Businesses
            </a>
            <a href="{{ route('superadmin.businesses.create') }}" class="nav-link {{ request()->routeIs('superadmin.businesses.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Register Business
            </a>

            <div class="nav-item-header">Monitoring & Infrastructure</div>
            <a href="{{ route('superadmin.campaigns.index') }}" class="nav-link {{ request()->routeIs('superadmin.campaigns.*') ? 'active' : '' }}">
                <i class="bi bi-send-check"></i> Platform Campaigns
            </a>
            <a href="{{ route('superadmin.settings.index') }}" class="nav-link {{ request()->routeIs('superadmin.settings.*') ? 'active' : '' }}">
                <i class="bi bi-sliders"></i> AI & Global Settings
            </a>

            <div class="nav-item-header">Session</div>
            <form action="{{ route('logout') }}" method="POST" class="px-3 py-2">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start">
                    <i class="bi bi-box-arrow-left me-2"></i> Sign Out
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-3">
                <h5 class="mb-0 fw-bold">@yield('page-title', 'Platform Management')</h5>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    <i class="bi bi-database me-1"></i> SaaS Multi-Tenant Engine
                </span>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2 border" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 text-primary"></i>
                        <span class="fw-semibold">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">{{ Auth::user()->email }}</h6></li>
                        <li><span class="dropdown-item-text text-muted small">Platform Super Admin</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 px-4 text-secondary small text-center">
            &copy; {{ date('Y') }} Nexteck365 Multi-Tenant Lead Scoring & Email Automation SaaS Platform.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
