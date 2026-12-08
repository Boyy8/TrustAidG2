<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TrustAid | Smart Student Assistance Distribution')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sidebar-bg: #0A1156;
            --sidebar-text: #ffffff;
            --active-bg: #2D82D6;
            --active-text: #ffffff;
            --accent-color: #0A1156;
            --btn-bg: #2D82D6;
            --btn-text: #ffffff;
        }

        /* Role 1: Student (Yellow Theme - SRS Fig 3.5-3.7) */
        body.theme-student {
            --sidebar-bg: #F5F500;
            --sidebar-text: #111111;
            --active-bg: #ffffff;
            --active-text: #111111;
            --accent-color: #111111;
            --btn-bg: #F5F500;
            --btn-text: #111111;
        }

        /* Role 2: PETAKOM Mart (Green Theme - SRS Fig 3.8-3.12) */
        body.theme-petakom {
            --sidebar-bg: #196F25;
            --sidebar-text: #ffffff;
            --active-bg: #28D146;
            --active-text: #ffffff;
            --accent-color: #196F25;
            --btn-bg: #28D146;
            --btn-text: #ffffff;
        }

        /* Role 3: TD HEPA & PETAKOM Advisor (Orange Theme - SRS Fig 3.13-3.14) */
        body.theme-tdhepa {
            --sidebar-bg: #F96302;
            --sidebar-text: #ffffff;
            --active-bg: #FFB347;
            --active-text: #ffffff;
            --accent-color: #F96302;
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
            --btn-bg: #38A8F8;
            --btn-text: #ffffff;
        }

        body { background-color: #f8f9fa; min-height: 100vh; display: flex; }
        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
            flex-shrink: 0;
        }
        .sidebar .brand {
            font-size: 1.5rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--sidebar-text);
            text-decoration: none;
        }
        .sidebar .nav-link {
            color: var(--sidebar-text);
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 0.35rem;
            font-weight: 500;
        }
        .sidebar .nav-link.active {
            background-color: var(--active-bg);
            color: var(--active-text);
            font-weight: 700;
            box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        }
        .main-wrapper { flex-grow: 1; padding: 2rem 2.5rem; }
        .role-pill {
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            padding: 0.5rem 2.2rem;
            border-radius: 0.6rem;
            font-weight: 700;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .page-heading { color: var(--accent-color); font-weight: 700; }
        .btn-role {
            background-color: var(--btn-bg);
            color: var(--btn-text);
            font-weight: 700;
            border: none;
        }
        .btn-role:hover { opacity: 0.9; color: var(--btn-text); }
    </style>
</head>
@php
    $role = trim($__env->yieldContent('role', 'admin'));
    $roleLabels = [
        'student' => 'Student',
        'petakom' => 'PETAKOM Mart',
        'tdhepa'  => 'TD HEPA',
        'admin'   => 'Admin',
    ];
@endphp
<body class="theme-{{ $role }}">

    <!-- Role-Based Left Sidebar -->
    <aside class="sidebar">
        <a href="{{ route('petakom.redemption') }}" class="brand">TrustAid</a>

        <nav class="nav flex-column flex-grow-1">
            @if($role === 'student')
                <a class="nav-link {{ request()->routeIs('student.redemption') ? 'active' : '' }}" href="{{ route('student.redemption') }}">Token Redemption</a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'student']) }}">Token Summary</a>
            @elseif($role === 'petakom')
                <a class="nav-link {{ request()->routeIs('petakom.redemption') ? 'active' : '' }}" href="{{ route('petakom.redemption') }}">Token Redemption</a>
                <a class="nav-link {{ request()->routeIs('petakom.transactions') ? 'active' : '' }}" href="{{ route('petakom.transactions') }}">Transaction</a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'petakom']) }}">Report & Monitoring</a>
            @elseif($role === 'tdhepa')
                <a class="nav-link {{ request()->routeIs('tdhepa.logs') ? 'active' : '' }}" href="{{ route('tdhepa.logs') }}">Welfare Distribution</a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'tdhepa']) }}">Report & Monitoring</a>
            @else
                <a class="nav-link {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}">Token Redemption</a>
                <a class="nav-link {{ request()->routeIs('reports.redemption*') ? 'active' : '' }}" href="{{ route('reports.redemption', ['role' => 'admin']) }}">Report & Monitoring</a>
            @endif

            <!-- Quick Role Switcher for Prototype Demonstration -->
            <hr class="my-3 opacity-25">
            <small class="px-2 mb-1 opacity-75 text-uppercase" style="font-size: 0.7rem;">Switch Role View</small>
            <a class="nav-link py-1 small" href="{{ route('student.redemption') }}">&bull; Student (Yellow)</a>
            <a class="nav-link py-1 small" href="{{ route('petakom.redemption') }}">&bull; PETAKOM Mart (Green)</a>
            <a class="nav-link py-1 small" href="{{ route('tdhepa.logs') }}">&bull; TD HEPA (Orange)</a>
            <a class="nav-link py-1 small" href="{{ route('admin.monitoring') }}">&bull; Faculty Admin (Navy)</a>
        </nav>

        <div class="mt-auto pt-3">
            <a href="{{ route('petakom.redemption') }}" class="nav-link">Logout</a>
        </div>
    </aside>

    <!-- Main Content Area -->
    <main class="main-wrapper">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="page-heading mb-0">@yield('header', 'TrustAid')</h2>
            <div class="role-pill">{{ $roleLabels[$role] ?? 'Admin' }}</div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm">
                <strong>Transaction Completed Successfully:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>