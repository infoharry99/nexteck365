<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Telecaller Panel') - {{ Auth::user()->business->name ?? 'Rova' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --bg-body: #f8fafc;
            --border-subtle: #e2e8f0;
            --accent-navy: #0b2341;
            --accent-blue: #2563eb;
        }
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-body);
            color: #0f172a;
        }
        .sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            background: #ffffff;
            border-right: 1px solid var(--border-subtle);
            z-index: 1040;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar-logo-icon {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            background: #2563eb;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .nav-link {
            color: #475569;
            padding: 0.6rem 0.9rem;
            margin: 0.2rem 0.75rem;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .nav-link.active, .nav-link:hover {
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.5rem;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        .stat-card {
            background: #fff;
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
        }
        .card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
        }
        .btn-navy-cta {
            background: var(--accent-navy);
            color: #fff;
            border: 1px solid var(--accent-navy);
            border-radius: 8px;
            font-weight: 600;
        }
        .btn-navy-cta:hover {
            background: #112e52;
            color: #fff;
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: static;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-logo-icon">
                <i class="bi bi-telephone-outbound-fill"></i>
            </div>
            <div class="overflow-hidden">
                <h6 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 0.95rem;">{{ Auth::user()->business->name ?? 'Rova' }}</h6>
                <span class="text-primary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.05em;">Telecaller Panel</span>
            </div>
        </div>

        <nav class="py-3 flex-grow-1">
            <a href="{{ route('telecaller.dashboard') }}" class="nav-link {{ request()->routeIs('telecaller.dashboard') && request('date') !== 'all' ? 'active' : '' }}">
                <i class="bi bi-telephone-forward-fill"></i> <span>Daily Call Queue</span>
            </a>
            <a href="{{ route('telecaller.dashboard', ['date' => 'all']) }}" class="nav-link {{ request('date') === 'all' ? 'active' : '' }}">
                <i class="bi bi-clock-history"></i> <span>All Assigned Calls</span>
            </a>
        </nav>

        <div class="p-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-2 fw-semibold">
                    <i class="bi bi-box-arrow-left"></i> Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main-content">
        <header class="top-navbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <div class="text-muted small" style="font-size: 0.72rem;">Telecaller Workspace</div>
                <h5 class="mb-0 fw-bold">@yield('page_title', 'My Assigned Calls')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border px-3 py-2">
                    <i class="bi bi-person-badge text-primary me-1"></i> {{ Auth::user()->name }}
                </span>
            </div>
        </header>

        <main class="p-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
