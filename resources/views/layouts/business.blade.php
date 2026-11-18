<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM') - {{ Auth::user()->business->name ?? 'Nexteck365' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <style>
        :root {
            --sidebar-width: 255px;
            --brand-primary: #4f46e5;
            --brand-secondary: #06b6d4;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
        }
        .sidebar {
            width: var(--sidebar-width);
            background: #090d16;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            overflow-y: auto;
        }
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            color: #fff;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .nav-item-header {
            padding: 0.85rem 1.5rem 0.25rem;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            font-weight: 700;
        }
        .nav-link {
            color: #94a3b8;
            padding: 0.55rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            font-size: 0.875rem;
            border-left: 3px solid transparent;
            transition: all 0.15s ease-in-out;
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
            padding: 0.75rem 2rem;
            position: sticky;
            top: 0;
            z-index: 990;
        }
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.875rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.03);
            background: #fff;
        }
        .stat-card {
            border: 1px solid #e2e8f0;
            border-radius: 0.875rem;
            transition: all 0.2s;
        }
        .stat-card:hover {
            box-shadow: 0 8px 16px -2px rgba(0, 0, 0, 0.06);
            transform: translateY(-2px);
        }
        .badge-hot {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
        .badge-warm {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .badge-medium {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .badge-low {
            background-color: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <div class="bg-primary rounded-3 p-2 text-white">
                <i class="bi bi-cpu-fill fs-5"></i>
            </div>
            <div class="overflow-hidden">
                <h6 class="mb-0 fw-bold text-white text-truncate">{{ Auth::user()->business->name ?? 'CRM Suite' }}</h6>
                <span class="badge bg-success-subtle text-success small" style="font-size: 0.65rem;">TENANT ACTIVE</span>
            </div>
        </div>

        <nav class="py-2">
            <div class="nav-item-header">Overview</div>
            <a href="{{ route('business.dashboard') }}" class="nav-link {{ request()->routeIs('business.dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard
            </a>
            <a href="{{ route('business.profile.edit') }}" class="nav-link {{ request()->routeIs('business.profile.*') ? 'active' : '' }}">
                <i class="bi bi-briefcase-fill"></i> Business Profile
            </a>

            <div class="nav-item-header">Prospect Intelligence</div>
            <a href="{{ route('business.contacts.index') }}" class="nav-link {{ request()->routeIs('business.contacts.*') ? 'active' : '' }}">
                <i class="bi bi-people-fill"></i> Contacts Database
            </a>
            <a href="{{ route('business.imports.index') }}" class="nav-link {{ request()->routeIs('business.imports.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-spreadsheet-fill"></i> Import Contacts
            </a>
            <a href="{{ route('business.scoring.index') }}" class="nav-link {{ request()->routeIs('business.scoring.*') ? 'active' : '' }}">
                <i class="bi bi-magic"></i> AI Lead Scoring
            </a>
            <a href="{{ route('business.interested.index') }}" class="nav-link {{ request()->routeIs('business.interested.*') ? 'active' : '' }}">
                <i class="bi bi-fire text-danger"></i> Interested Leads
            </a>

            <div class="nav-item-header">Outreach & Campaigns</div>
            <a href="{{ route('business.campaigns.index') }}" class="nav-link {{ request()->routeIs('business.campaigns.*') ? 'active' : '' }}">
                <i class="bi bi-send-fill"></i> Email Campaigns
            </a>
            <a href="{{ route('business.accounts.index') }}" class="nav-link {{ request()->routeIs('business.accounts.*') ? 'active' : '' }}">
                <i class="bi bi-envelope-at-fill"></i> Sending Accounts
            </a>
            <a href="{{ route('business.inbox.index') }}" class="nav-link {{ request()->routeIs('business.inbox.*') ? 'active' : '' }}">
                <i class="bi bi-inbox-fill"></i> Reply Inbox
            </a>

            <div class="nav-item-header">Content & Marketing</div>
            <a href="{{ route('business.blogs.index') }}" class="nav-link {{ request()->routeIs('business.blogs.*') ? 'active' : '' }}">
                <i class="bi bi-journal-richtext"></i> Blogs (Date-Wise)
            </a>
            <a href="{{ route('business.social-posts.index') }}" class="nav-link {{ request()->routeIs('business.social-posts.*') ? 'active' : '' }}">
                <i class="bi bi-share-fill"></i> Social Media Daily
            </a>

            <div class="nav-item-header">CRM & Analytics</div>
            <a href="{{ route('business.tasks.index') }}" class="nav-link {{ request()->routeIs('business.tasks.*') ? 'active' : '' }}">
                <i class="bi bi-check2-square"></i> Tasks & Follow-ups
            </a>
            <a href="{{ route('business.reports.index') }}" class="nav-link {{ request()->routeIs('business.reports.*') ? 'active' : '' }}">
                <i class="bi bi-bar-chart-line-fill"></i> Campaign Reports
            </a>

            <div class="nav-item-header">Account</div>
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
                <span class="badge bg-dark text-white px-3 py-2 rounded-pill">
                    <i class="bi bi-building me-1 text-primary"></i> {{ Auth::user()->business->name ?? 'Business Workspace' }}
                </span>
                <span class="text-secondary small d-none d-md-inline">
                    <i class="bi bi-shield-check text-success me-1"></i> Isolated Multi-Tenant Workspace #{{ Auth::user()->business_id }}
                </span>
            </div>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('business.contacts.create') }}" class="btn btn-outline-primary btn-sm rounded-pill">
                    <i class="bi bi-plus-lg me-1"></i> Add Contact
                </a>
                <a href="{{ route('business.campaigns.create') }}" class="btn btn-primary btn-sm rounded-pill shadow-sm">
                    <i class="bi bi-rocket-takeoff me-1"></i> New Campaign
                </a>

                <div class="dropdown ms-2">
                    <button class="btn btn-light btn-sm dropdown-toggle d-flex align-items-center gap-2 border rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle text-primary"></i>
                        <span class="fw-semibold">{{ Auth::user()->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">{{ Auth::user()->email }}</h6></li>
                        <li><span class="dropdown-item-text text-muted small">Business Admin</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('business.profile.edit') }}"><i class="bi bi-gear me-2"></i>Business Profile</a></li>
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

        <!-- Main Body Content -->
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

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top py-3 px-4 text-secondary small text-center">
            &copy; {{ date('Y') }} {{ Auth::user()->business->name ?? 'Nexteck365' }} &bull; Powered by Nexteck365 AI Lead Intelligence Engine
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
