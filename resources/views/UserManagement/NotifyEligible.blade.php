@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | Notify Eligible Students')
@section('role', 'admin')
@section('header', 'Set Criteria & Notify')
@section('content')
    @include('UserManagement._alerts')

    <div class="trust-card trust-card-accent mb-4">
        <div class="trust-card-header"><span><i class="bi bi-sliders me-2"></i>Eligibility Criteria</span></div>
        <form method="POST" action="{{ route('students.notify.send') }}" class="p-4">
            @csrf
            <p class="text-muted small">Students whose family income is at or below the limit are marked <b>Eligible</b> and receive an activation email. Others are marked <b>Not Eligible</b>.</p>
            <div class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label for="max_income" class="form-label fw-semibold">Maximum Family Income (RM)</label>
                    <input type="number" step="0.01" min="0" id="max_income" name="max_income" class="form-control" value="{{ old('max_income', 3000) }}" required>
                </div>
                <div class="col-md-4"><button class="btn btn-role w-100" type="submit"><i class="bi bi-envelope-check me-1"></i>Identify &amp; Send Emails</button></div>
            </div>
        </form>
    </div>

    <div class="trust-card">
        <div class="trust-card-header"><span><i class="bi bi-mortarboard me-2"></i>Students</span></div>
        <div class="table-responsive"><table class="table mb-0">
            <thead><tr><th>Name</th><th>Email</th><th>Income (RM)</th><th>Eligibility</th><th>Email</th><th>Account</th></tr></thead>
            <tbody>
            @forelse ($students as $s)
                <tr>
                    <td>{{ $s->userName }}</td><td>{{ $s->userEmail }}</td><td>{{ number_format($s->familyIncome, 2) }}</td>
                    <td>
                        @if ($s->eligibilityStatus)
                            <span class="badge rounded-pill {{ in_array($s->eligibilityStatus, ['Eligible','Approved']) ? 'text-bg-success' : 'text-bg-danger' }}">{{ $s->eligibilityStatus }}</span>
                        @else <span class="badge rounded-pill text-bg-secondary">Pending</span> @endif
                    </td>
                    <td>{{ $s->notificationStatus ?? '-' }}</td>
                    <td><span class="badge rounded-pill {{ $s->isActive ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $s->isActive ? 'Active' : 'Not activated' }}</span></td>
                </tr>
            @empty <tr><td colspan="6" class="text-muted">No students yet. Upload a list first.</td></tr> @endforelse
            </tbody>
        </table></div>
    </div>
@endsection