@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Notify Eligible Students')
@section('content')
    <style>
        .card { max-width: 900px; }
        table { width:100%; border-collapse:collapse; font-size:13px; margin-top:6px; }
        th, td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; }
        th { color:#555; font-size:12px; text-transform:uppercase; letter-spacing:.4px; }
        .pill { padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; }
        .p-green { background:#e8f6ee; color:#14573f; }
        .p-red { background:#fdecee; color:#a52834; }
        .p-grey { background:#eee; color:#666; }
        .row { display:flex; gap:12px; align-items:flex-end; margin-bottom:18px; }
        .row > div { flex:1; }
        .row .btn { width:auto; padding:13px 22px; margin-bottom:16px; }
    </style>

    <h2>Notify Eligible Students</h2>
    <p class="sub">Set the criteria. Students whose family income is at or below the limit are marked Eligible and get an activation email. Others are marked Not Eligible.</p>

    <form method="POST" action="{{ route('students.notify.send') }}">
        @csrf
        <div class="row">
            <div>
                <label for="max_income">Maximum Family Income (RM)</label>
                <input type="number" step="0.01" id="max_income" name="max_income" value="{{ old('max_income', 3000) }}" required style="margin-bottom:0">
            </div>
            <button class="btn" type="submit" style="margin-bottom:0">Identify &amp; Send Emails</button>
        </div>
    </form>

    <table>
        <tr><th>Name</th><th>Email</th><th>Income (RM)</th><th>Eligibility</th><th>Email</th><th>Account</th></tr>
        @forelse ($students as $s)
            <tr>
                <td>{{ $s->userName }}</td>
                <td>{{ $s->userEmail }}</td>
                <td>{{ number_format($s->familyIncome, 2) }}</td>
                <td>
                    @if ($s->eligibilityStatus)
                        <span class="pill {{ in_array($s->eligibilityStatus, ['Eligible','Approved']) ? 'p-green' : 'p-red' }}">{{ $s->eligibilityStatus }}</span>
                    @else <span class="pill p-grey">Pending</span> @endif
                </td>
                <td>{{ $s->notificationStatus ?? '-' }}</td>
                <td><span class="pill {{ $s->isActive ? 'p-green' : 'p-grey' }}">{{ $s->isActive ? 'Active' : 'Not activated' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="6">No students yet. Upload a list first.</td></tr>
        @endforelse
    </table>

    <a class="link" href="{{ route('students.import') }}">← Upload more students</a>
    <a class="link" href="{{ route('module1.hub') }}">← Back to Module 1</a>
@endsection