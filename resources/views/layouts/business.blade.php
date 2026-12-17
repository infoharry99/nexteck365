<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CRM') - {{ Auth::user()->business->name ?? 'Rova' }}</title>
    <!-- Google Font: Plus Jakarta Sans (Clean, Modern Geometric Typography) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
    <style>
        :root {
            --sidebar-width: 255px;
            --sidebar-collapsed-width: 70px;
            --font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            --brand-primary: #1d4ed8;
            --brand-primary-hover: #1e40af;
            --brand-navy-cta: #0b2341;
            --brand-navy-cta-hover: #112e52;
            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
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
            overflow-x: hidden;
        }

        /* Fixed Sidebar Architecture with Guaranteed Internal Scroll */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            max-height: 100vh;
            background: #ffffff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1050;
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: width 0.25s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.25s ease;
        }

        /* Fixed Top Header within Sidebar */
        .sidebar-brand {
            padding: 1.1rem 1.15rem;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--border-subtle);
            flex-shrink: 0;
            height: 64px;
        }

        .sidebar-brand-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            overflow: hidden;
            min-width: 0;
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
            border-radius: 8px;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
            box-shadow: 0 2px 4px rgba(29, 78, 216, 0.15);
        }

        .sidebar-brand-text {
            min-width: 0;
            transition: opacity 0.2s ease;
        }

        .sidebar-toggle-btn {
            background: transparent;
            border: 1px solid var(--border-default);
            border-radius: 6px;
            color: #64748b;
            padding: 0.25rem 0.45rem;
            line-height: 1;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .sidebar-toggle-btn:hover {
            background: #f8fafc;
            color: #0f172a;
            border-color: #cbd5e1;
        }

        /* Search Box in Sidebar */
        .sidebar-search-container {
            padding: 0.75rem 0.85rem 0.35rem;
            flex-shrink: 0;
            transition: opacity 0.2s ease;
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
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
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

        /* Dedicated Scrollable Menu Container (Guaranteed Scroll!) */
        .sidebar-nav-scroll {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding-top: 0.25rem;
            padding-bottom: 3.5rem;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 transparent;
        }

        .sidebar-nav-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-nav-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        .sidebar-nav-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        .nav-item-header {
            padding: 0.85rem 1.15rem 0.35rem;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #94a3b8;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-link {
            color: #475569;
            padding: 0.52rem 0.85rem;
            margin: 0 0.65rem 2px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.15s ease-in-out;
            text-decoration: none;
            white-space: nowrap;
        }

        .nav-link i {
            font-size: 1.1rem;
            color: #64748b;
            flex-shrink: 0;
            transition: color 0.15s ease;
        }

        .nav-link:hover {
            color: #0f172a;
            background: #f8fafc;
        }

        .nav-link:hover i {
            color: #1d4ed8;
        }

        /* Active Nav Link: Soft Blue Pill */
        .nav-link.active {
            color: #1d4ed8;
            background: #eff6ff;
            font-weight: 600;
        }

        .nav-link.active i {
            color: #1d4ed8;
        }

        /* ====================================================
           COLLAPSED SIDEBAR STATE & HOVER AUTO-EXPAND BEHAVIOR
           ==================================================== */
        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed-width);
        }

        body.sidebar-collapsed .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        body.sidebar-collapsed .sidebar-brand {
            justify-content: center;
            padding: 1.1rem 0.5rem;
        }

        body.sidebar-collapsed .sidebar-brand-text,
        body.sidebar-collapsed .sidebar-search-container,
        body.sidebar-collapsed .nav-item-header,
        body.sidebar-collapsed .nav-link span,
        body.sidebar-collapsed .nav-link .badge,
        body.sidebar-collapsed .sidebar-signout-text {
            display: none !important;
        }

        body.sidebar-collapsed .nav-link {
            justify-content: center;
            padding: 0.65rem 0;
            margin: 0 0.5rem 3px;
        }

        body.sidebar-collapsed .nav-link i {
            font-size: 1.25rem;
            margin: 0;
        }

        /* HOVER AUTO-EXPAND WHEN COLLAPSED */
        body.sidebar-collapsed .sidebar:hover {
            width: var(--sidebar-width);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.15), 0 8px 10px -6px rgba(15, 23, 42, 0.1);
        }

        body.sidebar-collapsed:has(.sidebar:hover) .main-content,
        body.sidebar-collapsed.sidebar-hovering .main-content {
            margin-left: var(--sidebar-width);
        }

        body.sidebar-collapsed .sidebar:hover .sidebar-brand {
            justify-content: space-between;
            padding: 1.1rem 1.15rem;
        }

        body.sidebar-collapsed .sidebar:hover .sidebar-brand-text {
            display: block !important;
        }

        body.sidebar-collapsed .sidebar:hover .sidebar-search-container {
            display: block !important;
        }

        body.sidebar-collapsed .sidebar:hover .nav-item-header {
            display: block !important;
        }

        body.sidebar-collapsed .sidebar:hover .nav-link span {
            display: inline-block !important;
        }

        body.sidebar-collapsed .sidebar:hover .nav-link .badge {
            display: inline-block !important;
        }

        body.sidebar-collapsed .sidebar:hover .sidebar-signout-text {
            display: inline-block !important;
        }

        body.sidebar-collapsed .sidebar:hover .nav-link {
            justify-content: flex-start;
            padding: 0.52rem 0.85rem;
            margin: 0 0.65rem 2px;
        }

        body.sidebar-collapsed .sidebar:hover .nav-link i {
            font-size: 1.1rem;
        }

        /* Main Content Layout */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-body);
            transition: margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Top Navbar */
        .top-navbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border-subtle);
            padding: 0.75rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 990;
            min-height: 64px;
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

        /* Custom CTA Buttons */
        .btn-navy-cta {
            background-color: var(--brand-navy-cta);
            color: #ffffff;
            border: 1px solid var(--brand-navy-cta);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.45rem 1rem;
            transition: all 0.15s ease-in-out;
        }

        .btn-navy-cta:hover {
            background-color: var(--brand-navy-cta-hover);
            color: #ffffff;
            border-color: var(--brand-navy-cta-hover);
            box-shadow: 0 2px 4px rgba(11, 35, 65, 0.15);
        }

        .btn-primary {
            background-color: var(--brand-primary);
            border-color: var(--brand-primary);
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.825rem;
            padding: 0.45rem 1rem;
        }

        .btn-primary:hover {
            background-color: var(--brand-primary-hover);
            border-color: var(--brand-primary-hover);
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
            border-color: #cbd5e1;
            color: #0f172a;
        }

        .user-avatar-circle {
            width: 36px;
            height: 36px;
            background-color: var(--brand-navy-cta);
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.78rem;
            letter-spacing: 0.03em;
            flex-shrink: 0;
        }

        /* Cards & Metric Cards */
        .card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.02), 0 1px 2px rgba(15, 23, 42, 0.01);
            background: #ffffff;
        }

        .stat-card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            background: #ffffff;
            padding: 1.25rem;
            transition: all 0.2s ease-in-out;
            position: relative;
        }

        .stat-card:hover {
            box-shadow: 0 8px 16px -4px rgba(15, 23, 42, 0.05);
            transform: translateY(-2px);
        }

        .stat-card .stat-label {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            margin-bottom: 0.35rem;
        }

        .stat-card .stat-value {
            font-size: 1.85rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1.1;
            margin-bottom: 0.25rem;
        }

        .stat-card .stat-icon-wrapper {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        /* Filter Cards */
        .filter-card {
            border: 1px solid var(--border-subtle);
            border-radius: 12px;
            background: #ffffff;
            padding: 1rem 1.25rem;
        }

        .form-label-filter {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #475569;
            margin-bottom: 0.3rem;
        }

        .form-control, .form-select {
            border: 1px solid var(--border-default);
            border-radius: 8px;
            font-size: 0.85rem;
            color: var(--text-heading);
            background-color: #ffffff;
            padding: 0.45rem 0.75rem;
            font-family: inherit;
        }

        .form-control:focus, .form-select:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            outline: none;
        }

        /* Tables */
        .table {
            color: var(--text-heading);
            vertical-align: middle;
            margin-bottom: 0;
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
            white-space: nowrap;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.85rem;
        }

        .table-hover tbody tr:hover {
            background-color: #f8fafc;
        }

        .avatar-initial {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.75rem;
            flex-shrink: 0;
        }

        .badge-pill-soft {
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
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

        .notification-bell-btn {
            position: relative;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid var(--border-default);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 1rem;
            text-decoration: none;
        }

        .notification-bell-btn:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .notification-count-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ef4444;
            color: #ffffff;
            font-size: 0.65rem;
            font-weight: 700;
            padding: 0.1rem 0.35rem;
            border-radius: 10px;
            border: 2px solid #ffffff;
            line-height: 1;
        }
    </style>
</head>
<body>

    <!-- Sidebar with Guaranteed Smooth Scroll & Expand/Collapse Capability -->
    <aside class="sidebar" id="appSidebar">
        <!-- Brand Header with Expand/Collapse Icon -->
        <div class="sidebar-brand">
            <div class="sidebar-brand-content">
                <div class="sidebar-logo-icon">
                    <i class="bi bi-cpu-fill"></i>
                </div>
                <div class="sidebar-brand-text overflow-hidden">
                    <h6 class="mb-0 fw-bold text-dark text-truncate" style="font-size: 0.95rem;">{{ Auth::user()->business->name ?? 'Rova' }}</h6>
                    <span class="text-muted fw-semibold text-uppercase" style="font-size: 0.65rem; letter-spacing: 0.04em;">
                        {{ Auth::user()->isBusinessViewer() ? 'Read-Only Viewer' : 'Business Admin' }}
                    </span>
                </div>
            </div>
            <!-- Top Expand / Collapse Button in Sidebar Brand -->
            <button type="button" class="sidebar-toggle-btn" id="sidebarCollapseBtn" title="Toggle Sidebar (Expand / Collapse)" onclick="toggleSidebar()">
                <i class="bi bi-layout-sidebar-inset" id="sidebarToggleIcon"></i>
            </button>
        </div>

        <!-- Real-time Interactive Sidebar Search -->
        <div class="sidebar-search-container">
            <div class="sidebar-search-box">
                <i class="bi bi-search"></i>
                <input type="text" id="sidebarSearchInput" placeholder="Search menu..." oninput="filterSidebarMenu(this.value)">
            </div>
        </div>

        <!-- Scrollable Navigation Container (Fully Scrolls with No Cutoff!) -->
        <div class="sidebar-nav-scroll" id="sidebarNavScroll">
            <nav id="sidebarNav">
                <div class="nav-item-header">Overview</div>
                <a href="{{ route('business.dashboard') }}" class="nav-link {{ request()->routeIs('business.dashboard') ? 'active' : '' }}" data-menu-item title="Dashboard">
                    <i class="bi bi-grid-1x2-fill"></i> <span>Dashboard</span>
                </a>
                <a href="{{ route('business.profile.edit') }}" class="nav-link {{ request()->routeIs('business.profile.*') ? 'active' : '' }}" data-menu-item title="Business Profile">
                    <i class="bi bi-briefcase-fill"></i> <span>Business Profile</span>
                </a>

                <div class="nav-item-header">Prospect Intelligence</div>
                <a href="{{ route('business.contacts.index') }}" class="nav-link {{ request()->routeIs('business.contacts.*') ? 'active' : '' }}" data-menu-item title="Contacts Database">
                    <i class="bi bi-people-fill"></i> <span>Contacts Database</span>
                </a>
                @unless(Auth::user()->isBusinessViewer())
                <a href="{{ route('business.imports.index') }}" class="nav-link {{ request()->routeIs('business.imports.*') ? 'active' : '' }}" data-menu-item title="Import Contacts">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i> <span>Import Contacts</span>
                </a>
                @endunless
                <a href="{{ route('business.scoring.index') }}" class="nav-link {{ request()->routeIs('business.scoring.*') ? 'active' : '' }}" data-menu-item title="AI Lead Scoring">
                    <i class="bi bi-magic"></i> <span>AI Lead Scoring</span>
                    <span class="badge bg-primary-subtle text-primary ms-auto" style="font-size: 0.65rem;">AI</span>
                </a>
                <a href="{{ route('business.interested.index') }}" class="nav-link {{ request()->routeIs('business.interested.*') ? 'active' : '' }}" data-menu-item title="Interested Leads">
                    <i class="bi bi-fire text-danger"></i> <span>Interested Leads</span>
                </a>

                <div class="nav-item-header">Outreach & Campaigns</div>
                <a href="{{ route('business.campaigns.index') }}" class="nav-link {{ request()->routeIs('business.campaigns.*') ? 'active' : '' }}" data-menu-item title="Email Campaigns">
                    <i class="bi bi-send-fill"></i> <span>Email Campaigns</span>
                </a>
                <a href="{{ route('business.accounts.index') }}" class="nav-link {{ request()->routeIs('business.accounts.*') ? 'active' : '' }}" data-menu-item title="Sending Accounts">
                    <i class="bi bi-envelope-at-fill"></i> <span>Sending Accounts</span>
                </a>
                <a href="{{ route('business.inbox.index') }}" class="nav-link {{ request()->routeIs('business.inbox.*') ? 'active' : '' }}" data-menu-item title="Reply Inbox">
                    <i class="bi bi-inbox-fill"></i> <span>Reply Inbox</span>
                </a>

                <div class="nav-item-header">Content & Marketing</div>
                <a href="{{ route('business.blogs.index') }}" class="nav-link {{ request()->routeIs('business.blogs.*') ? 'active' : '' }}" data-menu-item title="Blogs (Date-Wise)">
                    <i class="bi bi-journal-richtext"></i> <span>Blogs (Date-Wise)</span>
                </a>
                <a href="{{ route('business.social-posts.index') }}" class="nav-link {{ request()->routeIs('business.social-posts.*') ? 'active' : '' }}" data-menu-item title="Social Media Daily">
                    <i class="bi bi-share-fill"></i> <span>Social Media Daily</span>
                </a>

                <div class="nav-item-header">CRM & Analytics</div>
                <a href="{{ route('business.telecallers.index') }}" class="nav-link {{ request()->routeIs('business.telecallers.*') ? 'active' : '' }}" data-menu-item title="Telecallers & Calls">
                    <i class="bi bi-headset"></i> <span>Telecallers & Calls</span>
                </a>
                <a href="{{ route('business.tasks.index') }}" class="nav-link {{ request()->routeIs('business.tasks.*') ? 'active' : '' }}" data-menu-item title="Tasks & Follow-ups">
                    <i class="bi bi-check2-square"></i> <span>Tasks & Follow-ups</span>
                </a>
                <a href="{{ route('business.reports.index') }}" class="nav-link {{ request()->routeIs('business.reports.*') ? 'active' : '' }}" data-menu-item title="Campaign Reports">
                    <i class="bi bi-bar-chart-line-fill"></i> <span>Campaign Reports</span>
                </a>

                <div class="nav-item-header">Session</div>
                <form action="{{ route('logout') }}" method="POST" class="px-3 py-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100 text-start d-flex align-items-center gap-2 rounded-2" style="font-size: 0.8rem; font-weight: 600;" title="Sign Out">
                        <i class="bi bi-box-arrow-left"></i> <span class="sidebar-signout-text">Sign Out</span>
                    </button>
                </form>
            </nav>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Top Navbar with Breadcrumb, Hamburger/Toggle & Profile Actions -->
        <header class="top-navbar d-flex flex-wrap justify-content-between align-items-center gap-2">
            <!-- Left Header: Toggle Button, Breadcrumb & Title -->
            <div class="d-flex align-items-center gap-2">
                <!-- Top Navbar Sidebar Toggle Icon Button -->
                <button type="button" class="btn btn-light-outline btn-sm p-1 px-2 d-flex align-items-center justify-content-center" id="navbarSidebarToggle" title="Toggle Sidebar Menu" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <div>
                    <div class="breadcrumb-subtitle">
                        Dashboard / @yield('title', 'Overview')
                    </div>
                    <h1 class="navbar-page-title">
                        @yield('page_title', View::yieldContent('title', 'Dashboard'))
                    </h1>
                </div>
            </div>

            <!-- Right Header: Utility & Action Buttons -->
            <div class="d-flex align-items-center flex-wrap gap-2">
                <!-- Workspace Pill -->
                <div class="btn-light-outline py-1 px-3 d-flex align-items-center gap-2 small">
                    <i class="bi bi-building text-primary"></i>
                    <span class="fw-semibold">{{ Str::limit(Auth::user()->business->name ?? 'Workspace', 22) }}</span>
                </div>

                <!-- Notification Bell -->
                <a href="{{ route('business.inbox.index') }}" class="notification-bell-btn" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="notification-count-badge">3</span>
                </a>

                <!-- User Profile Avatar Pill -->
                <div class="dropdown">
                    <button class="btn btn-light-outline py-1 px-2 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <div class="user-avatar-circle">
                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                        </div>
                        <div class="text-start d-none d-md-block pe-1">
                            <div class="fw-bold text-dark text-uppercase line-height-1" style="font-size: 0.78rem;">{{ Auth::user()->name }}</div>
                            <div class="text-muted text-uppercase" style="font-size: 0.65rem; font-weight: 700;">
                                {{ Auth::user()->isBusinessViewer() ? 'READ-ONLY VIEWER' : 'BUSINESS ADMIN' }}
                            </div>
                        </div>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="font-size: 0.85rem;">
                        <li><h6 class="dropdown-header text-uppercase" style="font-size: 0.7rem;">{{ Auth::user()->email }}</h6></li>
                        <li><a class="dropdown-item" href="{{ route('business.profile.edit') }}"><i class="bi bi-briefcase me-2 text-primary"></i>Business Profile</a></li>
                        <li><a class="dropdown-item" href="{{ route('business.dashboard') }}"><i class="bi bi-grid me-2 text-secondary"></i>Dashboard</a></li>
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

                @unless(Auth::user()->isBusinessViewer())
                <!-- Action CTA Buttons (From Screenshot) -->
                <a href="{{ route('business.contacts.create') }}" class="btn btn-light-outline">
                    <i class="bi bi-person-plus me-1"></i> Add Contact
                </a>
                <a href="{{ route('business.campaigns.create') }}" class="btn btn-navy-cta">
                    <i class="bi bi-plus-lg me-1"></i> New Campaign
                </a>
                @endunless
            </div>
        </header>

        <!-- Main Body Content -->
        <main class="p-4 flex-grow-1">
            @if(Auth::user()->isBusinessViewer())
                <style>
                    main form[method="POST"] button[type="submit"]:not(.viewer-allow),
                    main form[method="post"] button[type="submit"]:not(.viewer-allow),
                    main a[href*="/create"],
                    main a[href*="/edit"],
                    main button[data-bs-toggle="modal"],
                    main .viewer-hide {
                        display: none !important;
                    }
                </style>
            @endif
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

        <!-- Footer -->
        <footer class="bg-white border-top py-3 px-4 text-muted small text-center" style="border-color: var(--border-subtle) !important;">
            &copy; {{ date('Y') }} {{ Auth::user()->business->name ?? 'Rova' }} &middot; AI-Powered Multi-Business Lead Generation & Email Automation CRM.
        </footer>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar Expand / Collapse with persistent preference
        function toggleSidebar() {
            const isCollapsed = document.body.classList.toggle('sidebar-collapsed');
            localStorage.setItem('sidebar_collapsed', isCollapsed ? 'true' : 'false');
            updateToggleIcon(isCollapsed);
        }

        function updateToggleIcon(isCollapsed) {
            const icon = document.getElementById('sidebarToggleIcon');
            if (icon) {
                if (isCollapsed) {
                    icon.classList.remove('bi-layout-sidebar-inset');
                    icon.classList.add('bi-layout-sidebar');
                } else {
                    icon.classList.remove('bi-layout-sidebar');
                    icon.classList.add('bi-layout-sidebar-inset');
                }
            }
        }

        // Apply saved collapse preference on initial load
        document.addEventListener('DOMContentLoaded', function() {
            const savedState = localStorage.getItem('sidebar_collapsed');
            if (savedState === 'true') {
                document.body.classList.add('sidebar-collapsed');
                updateToggleIcon(true);
            }

            const sidebar = document.getElementById('appSidebar');
            if (sidebar) {
                sidebar.addEventListener('mouseenter', function() {
                    if (document.body.classList.contains('sidebar-collapsed')) {
                        document.body.classList.add('sidebar-hovering');
                    }
                });
                sidebar.addEventListener('mouseleave', function() {
                    document.body.classList.remove('sidebar-hovering');
                });
            }
        });

        // Real-time Sidebar Search Filter
        function filterSidebarMenu(query) {
            query = query.toLowerCase().trim();
            const items = document.querySelectorAll('#sidebarNav [data-menu-item]');
            const headers = document.querySelectorAll('#sidebarNav .nav-item-header');

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (!query || text.includes(query)) {
                    item.style.display = 'flex';
                } else {
                    item.style.display = 'none';
                }
            });

            // Toggle category headers if all children are hidden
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
