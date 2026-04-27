<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>{{ config('app.name', 'HRMIS') }}</title>
    
    <!-- PWA Setup -->
    <link rel="manifest" href="{{ asset('manifest.json') }}">
    <meta name="theme-color" content="#1b4332">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.jpg') }}">
    
    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo.jpg') }}">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #1a1a1a;
        }
        body.sidebar-collapsed .sidebar {
            width: 80px;
        }
        body.sidebar-collapsed .sidebar .nav-link span,
        body.sidebar-collapsed .sidebar h5,
        body.sidebar-collapsed .sidebar p,
        body.sidebar-collapsed .sidebar .sidebar-heading,
        body.sidebar-collapsed .sidebar .logo-img {
            display: none;
        }
        body.sidebar-collapsed .sidebar .nav-link {
            text-align: center;
            padding: 12px;
            margin: 4px 16px;
            justify-content: center;
        }
        body.sidebar-collapsed .sidebar .nav-link:hover,
        body.sidebar-collapsed .sidebar .nav-link.active {
            transform: none; /* Prevent shifting when collapsed */
        }
        body.sidebar-collapsed .sidebar .nav-link i {
            margin-right: 0;
            font-size: 1.3rem;
        }
        body.sidebar-collapsed .main-content,
        body.sidebar-collapsed .navbar {
            margin-left: 80px;
        }
        .sidebar {
            font-family: 'Outfit', sans-serif;
            width: 260px;
            height: 100vh;
            position: fixed;
            background: linear-gradient(180deg, #1b4332 0%, #081c15 100%);
            color: white;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            box-shadow: 4px 0 10px rgba(0,0,0,0.1);
            overflow: visible !important;
        }

        /* Bottom Navigation for Mobile */
        .bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background: white;
            border-top: 1px solid #eee;
            z-index: 1500;
            padding: 10px 0;
            box-shadow: 0 -5px 20px rgba(0,0,0,0.05);
        }
        .bottom-nav .nav-item {
            flex: 1;
            text-align: center;
            color: #6c757d;
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
            transition: all 0.2s;
        }
        .bottom-nav .nav-item i {
            font-size: 1.4rem;
            margin-bottom: 2px;
        }
        .bottom-nav .nav-item.active {
            color: #2d6a4f;
        }
        .bottom-nav .nav-item.active i {
            color: #2d6a4f;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.7);
            padding: 12px 24px;
            border-radius: 12px;
            margin: 4px 16px;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            transform: translateX(5px);
        }
        .sidebar .nav-link i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        .main-content {
            margin-left: 260px;
            padding: 40px;
            min-height: 100vh;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .navbar {
            background: white !important;
            padding: 15px 40px;
            margin-left: 260px;
            border-bottom: 1px solid #eee;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-toggle-inside {
            position: absolute;
            right: 15px;
            top: 20px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid rgba(255, 255, 255, 0.2);
            z-index: 1001;
            transition: all 0.3s;
        }
        .sidebar-toggle-inside:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }
        body.sidebar-collapsed .sidebar-toggle-inside {
            right: 24px;
        }
        body.sidebar-collapsed .sidebar-toggle-inside i {
            transform: rotate(180deg);
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background-color: #2d6a4f;
            border-color: #2d6a4f;
            border-radius: 12px;
            padding: 10px 24px;
        }
        .btn-primary:hover {
            background-color: #1b4332;
            border-color: #1b4332;
        }

        /* Logo Shine Animation */
        @keyframes shine {
            0% { left: -150%; }
            50% { left: 150%; }
            100% { left: 150%; } /* pause delay */
        }
        .logo-wrapper {
            position: relative;
            display: inline-block;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 0 15px rgba(255,255,255,0.05);
            width: 80px;
            height: 80px;
        }
        .logo-wrapper::before {
            content: '';
            position: absolute;
            top: 0;
            left: -150%;
            width: 50%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.6) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            animation: shine 4s infinite;
            z-index: 2;
        }

        /* Text Shine Animation */
        @keyframes textShine {
            0% { background-position: 0% 50%; }
            100% { background-position: 100% 50%; }
        }
        .text-shine {
            background: linear-gradient(to right, #ffffff 20%, #74c69d 40%, #74c69d 60%, #ffffff 80%);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: textShine 3s linear infinite;
        }

        /* Print Styles for Professional Reports */
        @media print {
            @page {
                size: auto;
                margin: 0; /* Removing margins often hides the URL/Date footer */
            }
            body { 
                background: white !important; 
                margin: 1.6cm; /* Add manual margin back to the body for content safety */
            }
            .print-hide, .sidebar, .navbar, .bottom-nav, #mobileSidebarToggle, .sidebar-overlay { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; width: 100% !important; }
            .card { box-shadow: none !important; border: 1px solid #eee !important; border-radius: 8px !important; }
            .badge { border: 1px solid #000; color: #000 !important; background: transparent !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }

        /* Mobile Optimization */
        @media (max-width: 991.98px) {
            .sidebar {
                left: -280px;
                z-index: 2000;
            }
            body.mobile-sidebar-open .sidebar {
                left: 0;
            }
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(4px);
                z-index: 1999;
                display: none;
                opacity: 0;
                transition: opacity 0.3s;
            }
            body.mobile-sidebar-open .sidebar-overlay {
                display: block;
                opacity: 1;
            }
            .main-content, .navbar {
                margin-left: 0 !important;
                padding: 15px !important;
            }
            .navbar {
                padding: 10px 15px !important;
            }
            .breadcrumb, .text-end.me-4.pe-4 {
                display: none !important;
            }
            h3 {
                font-size: 1.2rem !important;
            }
            .sidebar-toggle-inside {
                display: none !important;
            }
            .bottom-nav {
                display: flex !important;
            }
            .main-content {
                padding-bottom: 90px !important; /* Space for bottom nav */
            }
            .navbar .container-fluid {
                display: flex !important;
                justify-content: flex-start;
                align-items: center;
                position: relative;
            }
            .navbar .d-flex.flex-column {
                position: absolute;
                left: 50%;
                transform: translateX(-50%);
                width: auto;
                text-align: center;
                margin-left: 0 !important;
            }
            #mobileSidebarToggle {
                margin-right: 0 !important;
            }
            .navbar .print-hide {
                display: none !important;
            }
            .navbar .ms-3.d-none.d-sm-block {
                display: none !important;
            }
        }

        /* Stack headers on extra small screens */
        @media (max-width: 575.98px) {
            .content-header {
                flex-direction: column;
                align-items: flex-start !important;
                gap: 15px;
            }
            .content-header .btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Table responsiveness across system */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #eee;
        }
        
        /* Touch target improvements */
        .btn, .nav-link {
            min-height: 44px;
            display: flex;
            align-items: center;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar">
        <button class="sidebar-toggle-inside" id="sidebarToggle">
            <i class="bi bi-chevron-left"></i>
        </button>
        <div class="p-4 text-center">
            <div class="logo-wrapper logo-img mb-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="img-fluid w-100 h-100" style="object-fit: cover;">
            </div>
            <h5 class="fw-bold mb-0 text-shine">HRMIS</h5>
            <p class="small opacity-50">Management System</p>
        </div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="/admin/dashboard">
                <i class="bi bi-grid-fill"></i> <span>Dashboard</span>
            </a>

            @if(Auth::user()->role === 'admin')
            <a class="nav-link {{ request()->is('admin/employees*') ? 'active' : '' }}" href="{{ route('employees.index') }}">
                <i class="bi bi-people-fill"></i> <span>Employees</span>
            </a>
            <a class="nav-link {{ request()->is('admin/payroll*') ? 'active' : '' }}" href="{{ route('payroll.index') }}">
                <i class="bi bi-cash-stack"></i> <span>Payroll</span>
            </a>
            <a class="nav-link {{ request()->is('admin/attendance*') ? 'active' : '' }}" href="{{ route('attendance.index') }}">
                <i class="bi bi-calendar-check-fill"></i> <span>Attendance</span>
            </a>

            <!-- Future Roadmap / Ongoing Processes -->
            <div class="sidebar-heading px-4 mt-4 mb-2 text-uppercase text-white opacity-50" style="font-size: 0.7rem; font-weight: bold; letter-spacing: 1px;">
                <span>In Development</span>
            </div>
            <a class="nav-link text-white-50 opacity-50" href="#" style="cursor: not-allowed;">
                <i class="bi bi-wallet2"></i> <span>Cash Advances</span>
            </a>
            <a class="nav-link text-white-50 opacity-50" href="#" style="cursor: not-allowed;">
                <i class="bi bi-signpost-split"></i> <span>Trip Management</span>
            </a>
            <a class="nav-link text-white-50 opacity-50" href="#" style="cursor: not-allowed;">
                <i class="bi bi-calendar2-x"></i> <span>Leave Management</span>
            </a>
            @endif

            @if(Auth::user()->role === 'superadmin')
            <a class="nav-link {{ request()->is('admin/users*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                <i class="bi bi-shield-lock-fill"></i> <span>System Users</span>
            </a>
            @endif

            <div class="mt-auto pb-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link text-danger bg-transparent border-0" style="width: calc(100% - 32px);">
                        <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </div>

    <!-- Bottom Navigation (Mobile Only) -->
    <div class="bottom-nav d-lg-none">
        <a href="/admin/dashboard" class="nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dash</span>
        </a>
        @if(Auth::user()->role === 'admin')
        <a href="{{ route('employees.index') }}" class="nav-item {{ request()->is('admin/employees*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Staff</span>
        </a>
        <a href="{{ route('payroll.index') }}" class="nav-item {{ request()->is('admin/payroll*') ? 'active' : '' }}">
            <i class="bi bi-cash-stack"></i>
            <span>Pay</span>
        </a>
        <a href="{{ route('attendance.index') }}" class="nav-item {{ request()->is('admin/attendance*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check-fill"></i>
            <span>Attend</span>
        </a>
        @endif
        <a href="#" class="nav-item" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();">
            <i class="bi bi-box-arrow-right text-danger"></i>
            <span class="text-danger">Exit</span>
        </a>
        <form id="logout-form-mobile" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>

    <!-- Top Navbar (Enterprise UI) -->
    <nav class="navbar navbar-light bg-white sticky-top py-3 border-bottom shadow-sm">
        <div class="container-fluid px-4">
            <!-- Mobile Menu Button -->
            <button class="btn btn-light d-lg-none me-3 shadow-sm border" id="mobileSidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <!-- Left Side: Breadcrumbs & Page Title -->
            <div class="d-flex flex-column">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1" style="font-size: 0.8rem;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">Dasutransco HRMIS</a></li>
                        <li class="breadcrumb-item"><span class="text-muted text-capitalize">{{ Auth::user()->role ?? 'System' }}</span></li>
                        <li class="breadcrumb-item active fw-semibold text-success" aria-current="page">@yield('page-title', 'Overview')</li>
                    </ol>
                </nav>
                <h3 class="mb-0 fw-bold text-dark" style="letter-spacing: -0.5px;">@yield('page-title', 'Overview')</h3>
            </div>
            
            <!-- Right Side: Live Clock & User Profile Profile -->
            <div class="d-flex align-items-center print-hide">
                <!-- Clock -->
                <div class="text-end me-4 pe-4 border-end">
                    <div class="fw-bold text-dark" id="liveTime" style="font-size: 0.95rem; font-variant-numeric: tabular-nums;">--:--:--</div>
                    <div class="text-muted" id="liveDate" style="font-size: 0.75rem;">Loading date...</div>
                </div>
                <!-- User Profile Snippet -->
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center border border-success border-opacity-25" style="width: 42px; height: 42px;">
                        <span class="text-success fw-bold">{{ strtoupper(substr(Auth::user()->username ?? 'A', 0, 1)) }}</span>
                    </div>
                    <div class="ms-3 d-none d-sm-block">
                        <div class="fw-bold text-dark text-capitalize lh-1 mb-1" style="font-size: 0.9rem;">{{ Auth::user()->username ?? 'Administrator' }}</div>
                        <div class="text-muted lh-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">System {{ Auth::user()->role ?? 'Admin' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.body.classList.toggle('sidebar-collapsed');
            
            // Store preference
            const isCollapsed = document.body.classList.contains('sidebar-collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });

        // Load preference
        if (localStorage.getItem('sidebarCollapsed') === 'true') {
            document.body.classList.add('sidebar-collapsed');
        }

        // Live Clock
        function updateClock() {
            const now = new Date();
            
            // Format time: 04:30:15 PM
            const timeOptions = { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
            document.getElementById('liveTime').textContent = now.toLocaleTimeString('en-US', timeOptions);
            
            // Format date: Tuesday, April 28, 2026
            const dateOptions = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
            document.getElementById('liveDate').textContent = now.toLocaleDateString('en-US', dateOptions);
        }
        
        // Update immediately, then every second
        updateClock();
        setInterval(updateClock, 1000);

        // Sidebar Toggle (Desktop)
        document.getElementById('sidebarToggle').addEventListener('click', () => {
            document.body.classList.toggle('sidebar-collapsed');
        });

        // Mobile Sidebar Logic
        const mobileToggle = document.getElementById('mobileSidebarToggle');
        const overlay = document.getElementById('sidebarOverlay');
        const body = document.body;

        const toggleMobileSidebar = () => {
            body.classList.toggle('mobile-sidebar-open');
        };

        if(mobileToggle) mobileToggle.addEventListener('click', toggleMobileSidebar);
        if(overlay) overlay.addEventListener('click', toggleMobileSidebar);

        // Close sidebar when clicking links on mobile
        document.querySelectorAll('.sidebar .nav-link').forEach(link => {
            link.addEventListener('click', () => {
                if(window.innerWidth < 992) {
                    body.classList.remove('mobile-sidebar-open');
                }
            });
        });
    </script>
    @stack('scripts')

    <!-- PWA Service Worker Registration -->
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js').then(registration => {
                    console.log('PWA ServiceWorker registered successfully with scope: ', registration.scope);
                }).catch(err => {
                    console.log('PWA ServiceWorker registration failed: ', err);
                });
            });
        }
    </script>
</body>
</html>
