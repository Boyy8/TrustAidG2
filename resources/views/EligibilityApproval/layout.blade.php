<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TrustAid | Eligibility & Approval')</title>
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
        body.theme-admin {
            --sidebar-bg: #0A1156;
            --sidebar-text: #ffffff;
            --active-bg: #2D82D6;
            --active-text: #ffffff;
            --accent-color: #0A1156;
            --accent-soft: rgba(10, 17, 86, 0.08);
            --btn-bg: #2D82D6;
            --btn-text: #ffffff;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #f4f6f9;
            min-height: 100vh;
            display: flex;
        }
        .sidebar {
            width: 260px;
            flex-shrink: 0;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
            box-shadow: 4px 0 18px rgba(0,0,0,0.06);
        }
        .sidebar .brand {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--sidebar-text);
            text-decoration: none;
            padding: 0.4rem 0.75rem 1.4rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .sidebar .nav-link {
            color: var(--sidebar-text);
            opacity: 0.88;
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.7rem 0.95rem;
            margin-bottom: 0.35rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            transition: all 0.2s ease;
        }
        .sidebar .nav-link:hover {
            opacity: 1;
            background-color: rgba(255,255,255,0.14);
        }
        .sidebar .nav-link.active {
            opacity: 1;
            background-color: var(--active-bg);
            color: var(--active-text);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(0,0,0,0.12);
        }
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
        .btn-role:hover { opacity: 0.92; transform: translateY(-1px); color: var(--btn-text); }
        .card {
            border: 1px solid rgba(226, 232, 240, 0.85);
            border-radius: 1rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            padding: 0.95rem 1.25rem;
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
    $role = trim($__env->yieldContent('role', 'admin'));
    $roleLabels = [
        'student' => 'Student',
        'tdhepa'  => 'TD HEPA',
        'advisor' => 'PETAKOM Advisor',
        'admin'   => 'Admin',
    ];
@endphp
<body class="theme-{{ $role }}">
    <aside class="sidebar">
        <span class="brand">
            <i class="bi bi-shield-check me-1"></i> TrustAid
        </span>

        <nav class="nav flex-column flex-grow-1">
            @if($role === 'student')
                <a class="nav-link {{ request()->routeIs('module2.student.password*') ? 'active' : '' }}" href="{{ route('module2.student.password') }}">
                    <i class="bi bi-key"></i> Change Password
                </a>
                @if(!(Auth::user()?->mustChangePassword))
                    <a class="nav-link {{ request()->routeIs('module2.student.profile*') ? 'active' : '' }}" href="{{ route('module2.student.profile') }}">
                        <i class="bi bi-person-lines-fill"></i> Update Profile
                    </a>
                    <a class="nav-link" href="{{ route('student.redemption', Auth::id()) }}">
                        <i class="bi bi-qr-code"></i> Token Redemption
                    </a>
                @endif
            @elseif($role === 'tdhepa')
                <a class="nav-link {{ request()->routeIs('module2.criteria*') ? 'active' : '' }}" href="{{ route('module2.criteria.index') }}">
                    <i class="bi bi-sliders"></i> Selection Criteria
                </a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active' : '' }}" href="{{ route('module2.reports.index') }}">
                    <i class="bi bi-clipboard-data"></i> Module 2 Reports
                </a>
                <a class="nav-link" href="{{ route('tdhepa.logs') }}">
                    <i class="bi bi-wallet2"></i> Welfare Distribution
                </a>
            @elseif($role === 'advisor')
                <a class="nav-link {{ request()->routeIs('module2.approved*') ? 'active' : '' }}" href="{{ route('module2.approved.index') }}">
                    <i class="bi bi-list-check"></i> Approved List
                </a>
            @else
                <a class="nav-link {{ request()->routeIs('module2.screening*') ? 'active' : '' }}" href="{{ route('module2.screening.index') }}">
                    <i class="bi bi-funnel"></i> Auto Screening
                </a>
                <a class="nav-link {{ request()->routeIs('module2.approval*') ? 'active' : '' }}" href="{{ route('module2.approval.index') }}">
                    <i class="bi bi-check2-square"></i> Eligibility Approval
                </a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active' : '' }}" href="{{ route('module2.reports.index') }}">
                    <i class="bi bi-clipboard-data"></i> Module 2 Reports
                </a>
                <a class="nav-link" href="{{ route('admin.monitoring') }}">
                    <i class="bi bi-speedometer2"></i> Token Monitoring
                </a>
            @endif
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

    <main class="main-wrapper">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="page-heading mb-0">@yield('header', 'TrustAid')</h2>
                <small class="text-muted">Faculty of Computing, UMPSA — Eligibility &amp; Approval</small>
            </div>
            <div class="role-pill">
                <i class="bi bi-person-badge"></i>
                <span>{{ Auth::user()->userName ?? ($roleLabels[$role] ?? 'User') }}</span>
            </div>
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
