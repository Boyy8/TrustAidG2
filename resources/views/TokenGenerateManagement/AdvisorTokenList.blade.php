@extends('layouts.sidenav')

@section('role', 'advisor')
@section('title', 'Student Token List | TrustAid')
@section('header', 'Student Token List')

@section('content')
<section class="trust-card trust-card-accent">
    <div class="trust-card-header flex-wrap gap-3">
        <div>
            <h4 class="mb-0 fw-bold" style="color: var(--accent-color);">
                <i class="bi bi-ticket-perforated-fill me-2"></i>Verified Student Tokens
            </h4>
            <small class="text-muted">Approved token details by academic semester.</small>
        </div>
        <span class="badge rounded-pill bg-light text-dark px-3 py-2">{{ $tokens->count() }} Tokens</span>
    </div>

    <div class="p-3 p-md-4">
        <form method="GET" action="{{ route('module3.token.advisor') }}" class="row g-2 mb-3">
            <div class="col-md-5 col-lg-4">
                <label for="semesterFilter" class="form-label fw-semibold">Academic Semester</label>
                <select id="semesterFilter" name="semester" class="form-select">
                    <option value="">All semesters</option>
                    @foreach($semesters as $semester)
                        <option value="{{ $semester }}" @selected($selectedSemester === $semester)>{{ $semester }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto align-self-end">
                <button type="submit" class="btn btn-role"><i class="bi bi-funnel me-1"></i> Filter</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Semester</th>
                        <th>Token ID</th>
                        <th>Token Value</th>
                        <th>Balance</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tokens as $token)
                        @php
                            $status = $token->tokenStatus;
                            if ($status === 'Active' && \Illuminate\Support\Carbon::parse($token->expiryDate)->isPast()) {
                                $status = 'Expired';
                            }
                            $semester = $token->academicSession ?: $token->user?->eligibilities?->first()?->semester;
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $token->user?->matricNo ?: ($token->user?->userName ?? '-') }}</td>
                            <td>{{ $token->user?->fullName ?: ($token->user?->userName ?? 'Unknown student') }}</td>
                            <td>{{ $semester ?: '—' }}</td>
                            <td>#{{ $token->tokenId }}</td>
                            <td>RM {{ number_format((float) $token->tokenValue, 2) }}</td>
                            <td class="fw-semibold">RM {{ number_format((float) $token->tokenBalance, 2) }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($token->expiryDate)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $status === 'Active' ? 'bg-success' : ($status === 'Used' ? 'bg-secondary' : 'bg-danger') }} px-3">
                                    {{ $status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">No verified tokens found for this semester.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection
