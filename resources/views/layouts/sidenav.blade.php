<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TrustAid | Smart Student Assistance Distribution')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --sidebar-bg: #0A1156;
            --sidebar-text: #ffffff;
            --active-bg: #2D82D6;
            --active-text: #ffffff;
            --accent-color: #0A1156;
            --accent-soft: rgba(10, 17, 86, 0.08);
            --btn-bg: #2D82D6;
            --btn-text: #ffffff;
        }

        /* Role 1: Student (Yellow Theme - SRS Fig 3.5-3.7) */
        body.theme-student {
            --sidebar-bg: #F5F500;
            --sidebar-text: #141414;
            --active-bg: #ffffff;
            --active-text: #141414;
            --accent-color: #141414;
            --accent-soft: rgba(245, 245, 0, 0.25);
            --btn-bg: #F5F500;
            --btn-text: #141414;
        }

        /* Role 2: PETAKOM Mart (Green Theme - SRS Fig 3.8-3.12) */
        body.theme-petakom {
            --sidebar-bg: #176B4D;
            --sidebar-text: #ffffff;
            --active-bg: #3FAE7F;
            --active-text: #ffffff;
            --accent-color: #176B4D;
            --accent-soft: rgba(23, 107, 77, 0.10);
            --btn-bg: #176B4D;
            --btn-text: #ffffff;
        }

        /* Role 3: TD HEPA & PETAKOM Advisor (Orange Theme - SRS Fig 3.13-3.14) */
        body.theme-tdhepa,
        body.theme-advisor {
            --sidebar-bg: #F96302;
            --sidebar-text: #ffffff;
            --active-bg: #FFB347;
            --active-text: #ffffff;
            --accent-color: #F96302;
            --accent-soft: rgba(249, 99, 2, 0.10);
            --btn-bg: #F96302;
            --btn-text: #ffffff;
        }

        /* Role 4: Faculty Admin (Navy Blue Theme - SRS Fig 3.15-3.16) */
        body.theme-admin {
            --sidebar-bg: #0A1156;
            --sidebar-text: #ffffff;
            --active-bg: #2D82D6;
            --active-text: #ffffff;
            --accent-color: #0A1156;
            --accent-soft: rgba(10, 17, 86, 0.08);
            --btn-bg: #38A8F8;
            --btn-text: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f3f5f9;
            color: #1e293b;
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            padding: 1.75rem 1.15rem;
            flex-shrink: 0;
            box-shadow: 4px 0 20px rgba(0,0,0,0.06);
        }
        .sidebar .brand {
            font-size: 1.6rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--sidebar-text);
            text-decoration: none;
        }
        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 0.72rem 1rem;
            border-radius: 0.75rem;
            margin-bottom: 0.4rem;
            font-weight: 600;
            font-size: 0.92rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.16);
            transform: translateX(3px);
        }
        .sidebar .nav-link.active {
            background-color: var(--active-bg);
            color: var(--active-text);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }

        /* Main Area & Enhanced Cards */
        .main-wrapper { flex-grow: 1; padding: 2rem 2.5rem; max-width: 100%; }
        .role-pill {
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding: 0.55rem 1.8rem;
            border-radius: 50rem;
            font-weight: 700;
            font-size: 0.9rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .page-heading { color: var(--accent-color); font-weight: 800; letter-spacing: -0.4px; }

        /* Stylish Elevated Div Boxes */
        .trust-card {
            background: #ffffff;
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }
        .trust-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.07);
        }
        .trust-card-header {
            padding: 1rem 1.35rem;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            font-weight: 700;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .trust-card-accent {
            border-top: 4px solid var(--sidebar-bg);
        }
        .stat-icon-box {
            width: 48px;
            height: 48px;
            border-radius: 0.85rem;
            background-color: var(--accent-soft);
            color: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .digital-token-card {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: #ffffff;
            border-radius: 1.15rem;
            padding: 1.5rem;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.18);
            position: relative;
            overflow: hidden;
        }
        .digital-token-card::after {
            content: '';
            position: absolute;
            right: -30px;
            top: -30px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
        }
        .btn-role {
            background-color: var(--btn-bg);
            color: var(--btn-text);
            font-weight: 700;
            border: none;
            border-radius: 0.65rem;
            padding: 0.55rem 1.25rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: all 0.2s ease;
        }
        .btn-role:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            color: var(--btn-text);
        }
        .table thead th {
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1rem;
        }
        .table tbody td {
            padding: 0.8rem 1rem;
            vertical-align: middle;
        }
    </style>
</head>
@php
    // Ready for Module 1 Auth Session, falls back cleanly to view @section('role')
    $role = trim($__env->yieldContent('role', Auth::user()->role ?? 'admin'));
    $roleLabels = [
        'student' => 'Student',
        'petakom' => 'PETAKOM Mart',
        'tdhepa'  => 'TD HEPA',
        'advisor' => 'PETAKOM Advisor',
        'admin'   => 'Admin',
    ];
@endphp
<body class="theme-{{ $role }}">

    <!-- Role-Based Left Sidebar -->
        <aside class="sidebar">
        <a href="{{ Auth::check() ? Auth::user()->homeUrl() : route('login') }}" class="brand">
            <i class="bi bi-shield-check me-1"></i> TrustAid
        </a>

        <nav class="nav flex-column flex-grow-1">
                        <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <i class="bi bi-person-circle"></i> My Profile
            </a>
            <hr class="my-2 opacity-25">
            @if($role === 'student')
                <a class="nav-link {{ request()->routeIs('student.redemption') ? 'active' : '' }}" href="{{ route('student.redemption') }}">
                    <i class="bi bi-qr-code"></i> Token Redemption
                </a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'student']) }}">
                    <i class="bi bi-pie-chart"></i> Token Summary
                </a>
                <a class="nav-link {{ request()->routeIs('module2.student.password*') ? 'active' : '' }}" href="{{ route('module2.student.password') }}">
                    <i class="bi bi-key"></i> Change Password
                </a>
                @if(!(Auth::user()?->mustChangePassword))
                    <a class="nav-link {{ request()->routeIs('module2.student.profile*') ? 'active' : '' }}" href="{{ route('module2.student.profile') }}">
                        <i class="bi bi-person-lines-fill"></i> Update Profile
                    </a>
                @endif
                <a class="nav-link {{ request()->routeIs('registration.*') ? 'active' : '' }}" href="{{ route('registration.edit') }}">
                    <i class="bi bi-person-vcard"></i> My Registration
                </a>
            @elseif($role === 'petakom')
                <a class="nav-link {{ request()->routeIs('petakom.redemption') ? 'active' : '' }}" href="{{ route('petakom.redemption') }}">
                    <i class="bi bi-upc-scan"></i> Token Redemption
                </a>
                <a class="nav-link {{ request()->routeIs('petakom.transactions') ? 'active' : '' }}" href="{{ route('petakom.transactions') }}">
                    <i class="bi bi-receipt"></i> Transaction
                </a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'petakom']) }}">
                    <i class="bi bi-bar-chart-line"></i> Report & Monitoring
                </a>
            @elseif($role === 'tdhepa')
                <a class="nav-link {{ request()->routeIs('tdhepa.logs') ? 'active' : '' }}" href="{{ route('tdhepa.logs') }}">
                    <i class="bi bi-wallet2"></i> Welfare Distribution
                </a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'tdhepa']) }}">
                    <i class="bi bi-pie-chart-fill"></i> Report & Monitoring
                </a>
                <a class="nav-link {{ request()->routeIs('module2.criteria*') ? 'active' : '' }}" href="{{ route('module2.criteria.index') }}">
                    <i class="bi bi-sliders"></i> Selection Criteria
                </a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active' : '' }}" href="{{ route('module2.reports.index') }}">
                    <i class="bi bi-clipboard-data"></i> Module 2 Reports
                </a>
                <a class="nav-link {{ request()->routeIs('m1.reports*') ? 'active' : '' }}" href="{{ route('m1.reports') }}">
                    <i class="bi bi-clipboard-data"></i> Eligibility Reports
                </a>
                <a class="nav-link {{ request()->routeIs('module3.token.*') ? 'active' : '' }}" href="{{ route('module3.token.index') }}">
                    <i class="bi bi-ticket"></i> Token Management
                </a>
            @elseif($role === 'advisor')
                <a class="nav-link {{ request()->routeIs('module2.approved*') ? 'active' : '' }}" href="{{ route('module2.approved.index') }}">
                    <i class="bi bi-list-check"></i> Approved List
                </a>
                <a class="nav-link {{ request()->routeIs('module3.token.advisor') ? 'active' : '' }}" href="{{ route('module3.token.advisor') }}">
                    <i class="bi bi-ticket-perforated"></i> Student Token List
                </a>
            @else
                <a class="nav-link {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}">
                    <i class="bi bi-speedometer2"></i> Token Redemption
                </a>
                <a class="nav-link {{ request()->routeIs('module3.token.monitoring') ? 'active' : '' }}" href="{{ route('module3.token.monitoring') }}">
                    <i class="bi bi-ticket"></i> Token Management
                </a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'admin']) }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Report & Monitoring
                </a>
                <a class="nav-link {{ request()->routeIs('module2.screening*') ? 'active' : '' }}" href="{{ route('module2.screening.index') }}">
                    <i class="bi bi-funnel"></i> Auto Screening
                </a>
                <a class="nav-link {{ request()->routeIs('module2.approval*') ? 'active' : '' }}" href="{{ route('module2.approval.index') }}">
                    <i class="bi bi-check2-square"></i> Eligibility Approval
                </a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active' : '' }}" href="{{ route('module2.reports.index') }}">
                    <i class="bi bi-clipboard-data"></i> Module 2 Reports
                </a>
                <a class="nav-link {{ request()->routeIs('module1.*', 'students.*', 'users.*', 'm1.*') ? 'active' : '' }}" href="{{ route('module1.hub') }}">
                    <i class="bi bi-people"></i> User Management
                </a>
            @endif

            <!-- Temporary Role Switcher (Remove once Module 1 Login Session is active) -->
            @guest
                <hr class="my-3 opacity-25">
                <small class="px-2 mb-1 opacity-75 text-uppercase fw-bold" style="font-size: 0.68rem;">Role Preview (Pre-Auth)</small>
                <a class="nav-link py-1 small" href="{{ route('student.redemption') }}">&bull; Student (Yellow)</a>
                <a class="nav-link py-1 small" href="{{ route('petakom.redemption') }}">&bull; PETAKOM Mart (Green)</a>
                <a class="nav-link py-1 small" href="{{ route('tdhepa.logs') }}">&bull; TD HEPA (Orange)</a>
                <a class="nav-link py-1 small" href="{{ route('admin.monitoring') }}">&bull; Faculty Admin (Navy)</a>
            @endguest
        </nav>

        <div class="mt-auto pt-3 border-top border-light border-opacity-25">
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="nav-link mb-0 w-100 text-start bg-transparent border-0">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-wrapper">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="page-heading mb-0">@yield('header', 'TrustAid')</h2>
                <small class="text-muted">Faculty of Computing, UMPSA — Welfare Assistance Portal</small>
            </div>
                <a href="{{ route('profile.edit') }}" class="role-pill text-decoration-none">
                <i class="bi bi-person-badge"></i>
                <span>{{ Auth::user()->userName ?? ($roleLabels[$role] ?? 'Admin') }}</span>
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 rounded-4 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-check-circle-fill fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger border-0 rounded-4 shadow-sm alert-dismissible fade show d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>