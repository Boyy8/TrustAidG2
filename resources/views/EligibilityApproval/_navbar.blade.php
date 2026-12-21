@php
    $navUser = auth()->user();
    $roleName = $navUser?->role?->roleName ?? '';
    $isStudent = $roleName === 'Student';
    $navBg = match ($roleName) {
        'Student' => '#F5F500',
        'TD HEPA', 'PETAKOM Advisor' => '#F96302',
        default => '#0A1156',
    };
@endphp
<nav class="navbar navbar-expand-lg {{ $isStudent ? 'navbar-light' : 'navbar-dark' }}" style="background-color: {{ $navBg }};">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | {{ $roleName ?: 'Module 2' }}</span>
        <div class="navbar-nav me-auto d-flex flex-row flex-wrap gap-2">
            @if($roleName === 'TD HEPA')
                <a class="nav-link {{ request()->routeIs('module2.criteria*') ? 'active fw-bold' : '' }}" href="{{ route('module2.criteria.index') }}">Selection Criteria</a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active fw-bold' : '' }}" href="{{ route('module2.reports.index') }}">Module 2 Reports</a>
                <a class="nav-link" href="{{ route('tdhepa.logs') }}">Welfare Logs</a>
            @elseif($roleName === 'Admin')
                <a class="nav-link {{ request()->routeIs('module2.screening*') ? 'active fw-bold' : '' }}" href="{{ route('module2.screening.index') }}">Auto Screening</a>
                <a class="nav-link {{ request()->routeIs('module2.approval*') ? 'active fw-bold' : '' }}" href="{{ route('module2.approval.index') }}">Eligibility Approval</a>
                <a class="nav-link {{ request()->routeIs('module2.reports*') ? 'active fw-bold' : '' }}" href="{{ route('module2.reports.index') }}">Module 2 Reports</a>
                <a class="nav-link" href="{{ route('admin.monitoring') }}">Token Monitoring</a>
            @elseif($roleName === 'Student')
                <a class="nav-link {{ request()->routeIs('module2.student.password*') ? 'active fw-bold' : '' }}" href="{{ route('module2.student.password') }}">Change Password</a>
                @if(!$navUser->mustChangePassword)
                    <a class="nav-link {{ request()->routeIs('module2.student.profile*') ? 'active fw-bold' : '' }}" href="{{ route('module2.student.profile') }}">Update Profile</a>
                    <a class="nav-link" href="{{ route('student.redemption', $navUser->userId) }}">Token Redemption</a>
                @endif
            @elseif($roleName === 'PETAKOM Advisor')
                <a class="nav-link {{ request()->routeIs('module2.approved*') ? 'active fw-bold' : '' }}" href="{{ route('module2.approved.index') }}">Approved List</a>
            @endif
        </div>
        <div class="d-flex align-items-center gap-3 {{ $isStudent ? 'text-dark' : 'text-white' }}">
            <span>{{ $navUser->userName ?? '' }}</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm {{ $isStudent ? 'btn-outline-dark' : 'btn-outline-light' }}">Logout</button>
            </form>
        </div>
    </div>
</nav>
