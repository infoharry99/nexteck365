<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Platform Management') - Nexteck365 Super Admin</title>
    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-width: 255px;
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --brand-primary: #1d4ed8;
            --brand-primary-hover: #1e40af;
            --brand-navy-cta: #0b2341;
            --brand-navy-cta-hover: #112e52;
            --bg-body: #f8fafc;
            --border-subtle: #eef2f6;
            --border-default: #e2e8f0;
            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;
        }

        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-body);
            color: var(--text-body);
            font-size: 0.875rem;
            line-height: 1.5;
        }

        .sidebar {
            width: var(--sidebar-width);
            background: #ffffff;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-right: 1px solid var(--border-subtle);
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            transition: all 0.2s ease-in-out;
        }

        .sidebar-brand {
            padding: 1.15rem 1.25rem;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-subtle);
        }

        .sidebar-brand-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            overflow: hidden;
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #0b2341 0%, #1e3a8a 100%);
            border-radius: 8px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .sidebar-search-container {
            padding: 0.75rem 1rem 0.35rem;
        }

        .sidebar-search-box {
            position: relative;
            background: #f8fafc;
            border: 1px solid var(--border-default);
            border-radius: 8px;
            display: flex;
            align-items: center;
            padding: 0.4rem 0.75rem;
            gap: 0.5rem;
        }

        .sidebar-search-box:focus-within {
            border-color: #2563eb;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.08);
        }

        .sidebar-search-box i {
            color: #94a3b8;
            font-size: 0.85rem;
        }

        .sidebar-search-box input {
            border: none;
            background: transparent;
            font-size: 0.8rem;
            color: var(--text-heading);
            width: 100%;
            outline: none;
            font-family: inherit;
        }

        .nav-item-header {
            padding: 0.85rem 1.15rem 0.35rem;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            font-weight: 700;
        }

        .nav-link {
            color: #475569;
            padding: 0.52rem 0.85rem;
            margin: 0 0.65rem 2px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.7rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
        }

        .nav-link i {
            font-size: 1.05rem;
            color: #64748b;
        }

        .nav-link:hover {
            color: #0f172a;
            background: #f8fafc;
        }

        .nav-link.active {
            color: #1d4ed8;
            background: #eff6ff;
            font-weight: 600;
        }

        .nav-link.active i {
            color: #1d4ed8;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-body);
        }

        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 990;
        }

        .breadcrumb-subtitle {
            font-size: 0.75rem;
            color: #64748b;
            font-weight: 500;
            margin-bottom: 0.15rem;
        }

        .navbar-page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0;
            letter-spacing: -0.01em;
        }

        .btn-navy-cta {
            background-color: var(--brand-navy-cta);
            color: #ffffff;
            border: 1px solid var(--brand-navy-cta);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.45rem 1rem;
        }

        .btn-navy-cta:hover {
            background-color: var(--brand-navy-cta-hover);
            color: #ffffff;
        }

        .btn-light-outline {
            background-color: #ffffff;
            border: 1px solid var(--border-default);
            color: #334155;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.45rem 0.95rem;
        }

        .btn-light-outline:hover {
            background-color: #f8fafc;
            color: #0f172a;
        }

        .user-avatar-circle {
            width: 36px;
            height: 36px;
            background-color: #0b2341;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.78rem;
            flex-shrink: 0;
        }

        .card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02);
            background: #ffffff;
        }

        .stat-card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            background: #ffffff;
            padding: 1.25rem;
            transition: all 0.2s;
        }

        .stat-card:hover {
            box-shadow: 0 8px 16px -4px rgba(15, 23, 42, 0.05);
            transform: translateY(-2px);
        }

        .form-control, .form-select {
            border: 1px solid var(--border-default);
            border-radius: 8px;
            font-size: 0.85rem;
            font-family: inherit;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1rem;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-content">
                <div class="sidebar-logo-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-dark" style="font-size: 0.95rem;">Nexteck365</h6>
                    <span class="text-danger fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">SUPER ADMIN</span>
                </div>
            </div>
        </div>

        <div class="sidebar-search-container">
            <div class="sidebar-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="superadminSearchInput" placeholder="Search menu..." oninput="filterSuperadminMenu(this.value)">
            </div>
        </div>

        <nav class="py-1 flex-grow-1" id="superadminNav">
            <div class="nav-item-header">Platform Intelligence</div>
            <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}" data-menu-item>
                <i class="bi bi-speedometer2"></i> <span>Global Dashboard</span>
            </a>

            <div class="nav-item-header">Tenant Management</div>
            <a href="{{ route('superadmin.businesses.index') }}" class="nav-link {{ request()->routeIs('superadmin.businesses.index') || request()->routeIs('superadmin.businesses.show') ? 'active' : '' }}" data-menu-item>
                <i class="bi bi-buildings"></i> <span>Registered Businesses</span>
            </a>
            <a href="{{ route('superadmin.businesses.create') }}" class="nav-link {{ request()->routeIs('superadmin.businesses.create') ? 'active' : '' }}" data-menu-item>
                <i class="bi bi-plus-circle"></i> <span>Register Business</span>
            </a>

            <div class="nav-item-header">Monitoring & Infrastructure</div>
            <a href="{{ route('superadmin.campaigns.index') }}" class="nav-link {{ request()->routeIs('superadmin.campaigns.*') ? 'active' : '' }}" data-menu-item>
                <i class="bi bi-send-check"></i> <span>Platform Campaigns</span>
            </a>
            <a href="{{ route('superadmin.settings.index') }}" class="nav-link {{ request()->routeIs('superadmin.settings.*') ? 'active' : '' }}" data-menu-item>
                <i class="bi bi-sliders"></i> <span>AI & Global Settings</span>
            </a>

            <div class="nav-item-header">Session</div>
            <form action="{{ route('logout') }}" method="POST" class="px-3 py-2">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start d-flex align-items-center gap-2 rounded-2" style="font-size: 0.8rem; font-weight: 600;">
                    <i class="bi bi-box-arrow-left"></i> Sign Out
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Navbar -->
        <header class="top-navbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="breadcrumb-subtitle">
                    Platform / @yield('title', 'Overview')
                </div>
                <h1 class="navbar-page-title">
                    @yield('page_title', View::yieldContent('title', 'Platform Management'))
                </h1>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('superadmin.businesses.create') }}" class="btn btn-navy-cta">
                    <i class="bi bi-plus-lg me-1"></i> Register Business
                </a>

                <div class="dropdown ms-2">
                    <button class="btn btn-light-outline py-1 px-2 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar-circle">
                            SA
                        </div>
                        <div class="text-start d-none d-md-block pe-1">
                            <div class="fw-bold text-dark text-uppercase line-height-1" style="font-size: 0.78rem;">{{ Auth::user()->name }}</div>
                            <div class="text-danger text-uppercase" style="font-size: 0.65rem; font-weight: 700;">SUPER ADMIN</div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size: 0.85rem;">
                        <li><h6 class="dropdown-header text-uppercase" style="font-size: 0.7rem;">{{ Auth::user()->email }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('superadmin.settings.index') }}"><i class="bi bi-sliders me-2 text-primary"></i>Settings</a></li>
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
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 px-4 text-muted small text-center" style="border-color: var(--border-subtle) !important;">
            &copy; {{ date('Y') }} Nexteck365 Multi-Tenant Lead Scoring & Email Automation SaaS Platform.
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterSuperadminMenu(query) {
            query = query.toLowerCase().trim();
            const items = document.querySelectorAll('#superadminNav [data-menu-item]');
            const headers = document.querySelectorAll('#superadminNav .nav-item-header');

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (!query || text.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            headers.forEach(header => {
                let nextElem = header.nextElementSibling;
                let hasVisible = false;
                while (nextElem && !nextElem.classList.contains('nav-item-header')) {
                    if (nextElem.matches('[data-menu-item]') && nextElem.style.display !== 'none') {
                        hasVisible = true;
                        break;
                    }
                    nextElem = nextElem.nextElementSibling;
                }
                header.style.display = (hasVisible || !query) ? 'block' : 'none';
            });
        }
    </script>
    @yield('scripts')
</body>
</html>
