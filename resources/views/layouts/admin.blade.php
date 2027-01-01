<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - Saegis Campus CMS</title>

    <!-- Bootstrap 5 & FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        :root {
            --saegis-navy: #0b2545;
            --saegis-blue: #134074;
            --saegis-accent: #1d8cf8;
            --sidebar-width: 260px;
        }
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }
        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--saegis-navy) 0%, #081b33 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            transition: transform 0.25s ease;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sidebar-brand img {
            height: 36px;
            background: #fff;
            padding: 4px 8px;
            border-radius: 6px;
        }
        .sidebar-section-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.45);
            padding: 1.1rem 1.5rem 0.4rem;
            font-weight: 700;
        }
        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.65rem 1.5rem;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 3px solid transparent;
            transition: all 0.2s;
        }
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.08);
            border-left-color: var(--saegis-accent);
        }
        .sidebar-nav .nav-link i {
            width: 18px;
            text-align: center;
        }
        /* Main Wrapper */
        .admin-main {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .admin-topbar {
            background: #fff;
            border-bottom: 1px solid #e5e9f2;
            padding: 0.85rem 1.75rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .admin-content {
            padding: 1.75rem;
            flex: 1;
        }
        .stat-card {
            border: none;
            border-radius: 12px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(11, 37, 69, 0.08) !important;
        }
        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        @media (max-width: 991.98px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- SIDEBAR -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="Saegis Logo">
            <div>
                <div class="fw-bold lh-1">Saegis CMS</div>
                <small class="text-white-50" style="font-size: 0.72rem;">Admin Control Panel</small>
            </div>
        </div>

        <nav class="sidebar-nav py-2">
            <div class="sidebar-section-label">Overview</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-gauge-high"></i> Dashboard
                    </a>
                </li>
            </ul>

            <div class="sidebar-section-label">Academics</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50" title="Coming in Phase 3">
                        <i class="fas fa-building-columns"></i> Faculties <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50" title="Coming in Phase 3">
                        <i class="fas fa-sitemap"></i> Departments <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50" title="Coming in Phase 3">
                        <i class="fas fa-layer-group"></i> Course Categories <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 3</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50" title="Coming in Phase 4">
                        <i class="fas fa-graduation-cap"></i> Courses <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 4</span>
                    </a>
                </li>
            </ul>

            <div class="sidebar-section-label">Campus & Media</div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.hero-slides.index') }}" class="nav-link {{ request()->routeIs('admin.hero-slides.*') ? 'active' : '' }}">
                    <i class="fas fa-images"></i> Hero Banners <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 5</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.news.index') }}" class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                    <i class="fas fa-newspaper"></i> News & Events <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 5</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50">
                        <i class="fas fa-quote-left"></i> Testimonials <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 5</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled text-white-50">
                        <i class="fas fa-chalkboard-user"></i> Academic Staff <span class="badge bg-secondary ms-auto" style="font-size:0.65rem;">Phase 6</span>
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h5>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View Website
                </a>

                <div class="dropdown">
                    <button class="btn btn-light btn-sm dropdown-toggle fw-semibold" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-1 text-primary"></i> {{ Auth::user()->name }}
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><span class="dropdown-item-text small text-muted">{{ Auth::user()->email }}</span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Body -->
        <main class="admin-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.getElementById('adminSidebar').classList.toggle('show');
        });
    </script>
    @stack('scripts')
</body>
</html>