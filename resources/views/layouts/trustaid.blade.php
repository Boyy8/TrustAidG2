<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TrustAid | Smart Student Assistance Distribution')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7fa; }
        .navbar-trustaid { background: linear-gradient(90deg, #003366 0%, #005b96 100%); }
        .nav-link.active { font-weight: 600; border-bottom: 2px solid #ffc107; }
    </style>
</head>
<body>
    <!-- Unified Navigation across Module 4 Roles -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-trustaid shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('petakom.redemption') }}">
                TrustAid <span class="badge bg-warning text-dark ms-1">FK UMPSA</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#trustaidNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="trustaidNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('student.redemption') ? 'active' : '' }}" href="{{ route('student.redemption') }}">Student Token</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petakom.redemption') ? 'active' : '' }}" href="{{ route('petakom.redemption') }}">PETAKOM Counter</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('petakom.transactions') ? 'active' : '' }}" href="{{ route('petakom.transactions') }}">Outlet Records</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('tdhepa.logs') ? 'active' : '' }}" href="{{ route('tdhepa.logs') }}">TD HEPA Logs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.monitoring') ? 'active' : '' }}" href="{{ route('admin.monitoring') }}">Admin Monitoring</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.dashboard') }}">Reports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <!-- Dynamic User Feedback Loop (Alerts & Errors) -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <strong>Success:</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                <strong>Error:</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>