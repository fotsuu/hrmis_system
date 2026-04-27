<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'HRMIS') }}</title>
    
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
                margin: 10mm; /* This removes the default browser header/footer text */
            }
            body { background: white !important; font-size: 12px; }
            .sidebar, .navbar, .sidebar-toggle-inside, .print-hide { display: none !important; }
            .main-content { margin-left: 0 !important; padding: 0 !important; }
            .card { box-shadow: none !important; border: 1px solid #ddd !important; border-radius: 0 !important; }
            .badge { border: 1px solid #000; color: #000 !important; background: transparent !important; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
    </style>
</head>
<body>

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

    <!-- Top Navbar (Enterprise UI) -->
    <nav class="navbar navbar-light bg-white sticky-top py-3 border-bottom shadow-sm">
        <div class="container-fluid px-4">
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
    </script>
    @stack('scripts')
</body>
</html>
