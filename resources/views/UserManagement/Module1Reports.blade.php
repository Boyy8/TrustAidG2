@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | Eligibility Reports')
@section('role', $roleKey)
@section('header', 'Eligibility Reports')
@section('content')
    @include('UserManagement._alerts')

    <div class="row g-3 mb-4">
        @php
            $stats = [
                ['bi-mortarboard',  $totalStudents, 'Total students'],
                ['bi-patch-check',  ($summary['Eligible'] ?? 0) + ($summary['Approved'] ?? 0), 'Eligible / Approved'],
                ['bi-x-octagon',    $summary['Not Eligible'] ?? 0, 'Not eligible'],
                ['bi-person-check', $activated, 'Accounts activated'],
            ];
        @endphp
        @foreach ($stats as [$icon, $num, $label])
            <div class="col-6 col-xl-3">
                <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
                    <div class="stat-icon-box"><i class="bi {{ $icon }}"></i></div>
                    <div><div class="fs-4 fw-bold lh-1">{{ $num }}</div><small class="text-muted">{{ $label }}</small></div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="trust-card mb-4">
        <div class="trust-card-header">
            <span><i class="bi bi-list-check me-2"></i>Shortlist Report (Eligible Students)</span>
            <a class="btn btn-sm btn-role" href="{{ route('m1.reports.export') }}"><i class="bi bi-download me-1"></i>Download CSV</a>
        </div>
        <div class="table-responsive"><table class="table mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Matric</th><th>Income (RM)</th><th>Financial Aid</th><th>Status</th><th>Verified</th></tr></thead>
            <tbody>
            @forelse ($shortlist as $r)
                <tr><td>{{ $r->userName }}</td><td>{{ $r->userEmail }}</td><td>{{ $r->matricNo ?? '-' }}</td>
                    <td>{{ number_format($r->familyIncome ?? 0, 2) }}</td><td>{{ $r->financialAid ?? '-' }}</td>
                    <td><span class="badge rounded-pill text-bg-success">{{ $r->eligibilityStatus }}</span></td><td>{{ $r->verificationDate }}</td></tr>
            @empty <tr><td colspan="7" class="text-muted">No eligible students yet.</td></tr> @endforelse
            </tbody>
        </table></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="trust-card h-100">
                <div class="trust-card-header"><span><i class="bi bi-sliders me-2"></i>Criteria Report</span></div>
                <div class="table-responsive"><table class="table mb-0">
                    <thead><tr><th>Max income (RM)</th><th>Set by</th><th>Date</th></tr></thead>
                    <tbody>
                    @forelse ($criteria as $c)
                        <tr><td>{{ number_format($c->maxIncome, 2) }}</td><td>{{ $c->userName ?? '-' }}</td><td>{{ $c->created_at }}</td></tr>
                    @empty <tr><td colspan="3" class="text-muted">No criteria set yet.</td></tr> @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="trust-card h-100">
                <div class="trust-card-header"><span><i class="bi bi-envelope-paper me-2"></i>Notification Log</span></div>
                <div class="table-responsive"><table class="table mb-0">
                    <thead><tr><th>Student</th><th>Eligibility</th><th>Email</th><th>Date</th></tr></thead>
                    <tbody>
                    @forelse ($notifications as $n)
                        <tr><td>{{ $n->userName }}</td><td>{{ $n->eligibilityStatus }}</td>
                            <td><span class="badge rounded-pill {{ $n->notificationStatus === 'Sent' ? 'text-bg-success' : ($n->notificationStatus === 'Failed' ? 'text-bg-danger' : 'text-bg-secondary') }}">{{ $n->notificationStatus }}</span></td>
                            <td>{{ $n->notificationDate }}</td></tr>
                    @empty <tr><td colspan="4" class="text-muted">Nothing sent yet.</td></tr> @endforelse
                    </tbody>
                </table></div>
            </div>
        </div>
    </div>

    @if ($isAdmin)
        <div class="trust-card">
            <div class="trust-card-header"><span><i class="bi bi-activity me-2"></i>Access Activity (latest 30)</span></div>
            <div class="table-responsive"><table class="table mb-0">
                <thead><tr><th>Time</th><th>Email</th><th>Event</th><th>IP</th></tr></thead>
                <tbody>
                @forelse ($access as $a)
                    <tr><td>{{ $a->created_at }}</td><td>{{ $a->email }}</td>
                        <td><span class="badge rounded-pill {{ $a->event === 'Login' ? 'text-bg-success' : ($a->event === 'Logout' ? 'text-bg-secondary' : 'text-bg-danger') }}">{{ $a->event }}</span></td>
                        <td>{{ $a->ipAddress }}</td></tr>
                @empty <tr><td colspan="4" class="text-muted">No activity recorded yet.</td></tr> @endforelse
                </tbody>
            </table></div>
        </div>
    @endif
@endsection