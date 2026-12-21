@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Reports')
@section('cardclass', 'wide')
@section('content')
    <h2>Module 1 Reports</h2>
    <p class="sub">Support for decision making: who is eligible, who has been notified, and who accessed the system.</p>

    <div class="grid">
        <div class="stat"><b>{{ $totalStudents }}</b><span>Total students</span></div>
        <div class="stat"><b>{{ ($summary['Eligible'] ?? 0) + ($summary['Approved'] ?? 0) }}</b><span>Eligible / Approved</span></div>
        <div class="stat"><b>{{ $summary['Not Eligible'] ?? 0 }}</b><span>Not eligible</span></div>
        <div class="stat"><b>{{ $activated }}</b><span>Accounts activated</span></div>
    </div>

    <h3 class="top"><span>Shortlist Report (Eligible Students)</span>
        <a class="btn btn-outline btn-sm" href="{{ route('m1.reports.export') }}">Download CSV</a></h3>
    <div class="scroll"><table>
        <tr><th>Name</th><th>Email</th><th>Matric</th><th>Income (RM)</th><th>Financial Aid</th><th>Status</th><th>Verified</th></tr>
        @forelse ($shortlist as $r)
            <tr><td>{{ $r->userName }}</td><td>{{ $r->userEmail }}</td><td>{{ $r->matricNo ?? '-' }}</td>
                <td>{{ number_format($r->familyIncome ?? 0, 2) }}</td><td>{{ $r->financialAid ?? '-' }}</td>
                <td><span class="pill p-green">{{ $r->eligibilityStatus }}</span></td><td>{{ $r->verificationDate }}</td></tr>
        @empty <tr><td colspan="7">No eligible students yet.</td></tr> @endforelse
    </table></div>

    <h3>Criteria Report</h3>
    <div class="scroll"><table>
        <tr><th>Maximum family income (RM)</th><th>Set by</th><th>Date</th></tr>
        @forelse ($criteria as $c)
            <tr><td>{{ number_format($c->maxIncome, 2) }}</td><td>{{ $c->userName ?? '-' }}</td><td>{{ $c->created_at }}</td></tr>
        @empty <tr><td colspan="3">No criteria set yet.</td></tr> @endforelse
    </table></div>

    <h3>Notification Log</h3>
    <div class="scroll"><table>
        <tr><th>Student</th><th>Email</th><th>Eligibility</th><th>Email status</th><th>Date</th></tr>
        @forelse ($notifications as $n)
            <tr><td>{{ $n->userName }}</td><td>{{ $n->userEmail }}</td><td>{{ $n->eligibilityStatus }}</td>
                <td><span class="pill {{ $n->notificationStatus === 'Sent' ? 'p-green' : ($n->notificationStatus === 'Failed' ? 'p-red' : 'p-grey') }}">{{ $n->notificationStatus }}</span></td>
                <td>{{ $n->notificationDate }}</td></tr>
        @empty <tr><td colspan="5">Nothing sent yet.</td></tr> @endforelse
    </table></div>

    @if ($isAdmin)
        <h3>Access Activity (latest 30)</h3>
        <div class="scroll"><table>
            <tr><th>Time</th><th>Email</th><th>Event</th><th>IP</th></tr>
            @forelse ($access as $a)
                <tr><td>{{ $a->created_at }}</td><td>{{ $a->email }}</td>
                    <td><span class="pill {{ $a->event === 'Login' ? 'p-green' : ($a->event === 'Logout' ? 'p-grey' : 'p-red') }}">{{ $a->event }}</span></td>
                    <td>{{ $a->ipAddress }}</td></tr>
            @empty <tr><td colspan="4">No activity recorded yet.</td></tr> @endforelse
        </table></div>
    @endif

    <a class="link" href="{{ auth()->user()->homeUrl() }}">← Back to my page</a>
@endsection