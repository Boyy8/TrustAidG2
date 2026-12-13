@extends('layouts.module4')

@section('role', 'admin')
@section('title', 'Admin Welfare Monitoring | TrustAid')
@section('header', 'Token Redemption & Monitoring')

@section('content')
@php
    $activeCount = $tokens->where('tokenStatus', 'Active')->count();
    $usedOrExpiredCount = $tokens->whereIn('tokenStatus', ['Used', 'Expired'])->count();
    $totalRedeemed = $tokens->sum(fn($t) => max(0, $t->tokenValue - $t->tokenBalance));
@endphp

<!-- Admin Overview KPI Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-check2-circle"></i></div>
            <div>
                <small class="text-muted d-block">Active Tokens</small>
                <h4 class="fw-extrabold mb-0">{{ $activeCount }} <span class="fs-6 fw-normal text-muted">/ {{ $tokens->count() }} Total</span></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-cash-stack"></i></div>
            <div>
                <small class="text-muted d-block">Total Welfare Redeemed</small>
                <h4 class="fw-extrabold mb-0" style="color: #0A1156;">RM {{ number_format($totalRedeemed, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-journal-check"></i></div>
            <div>
                <small class="text-muted d-block">Completed / Expired Tokens</small>
                <h4 class="fw-extrabold mb-0 text-secondary">{{ $usedOrExpiredCount }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Student Welfare Distribution Logs -->
<div class="trust-card trust-card-accent mb-4">
    <div class="trust-card-header">
        <span style="color: #0A1156;"><i class="bi bi-shield-lock-fill me-2"></i> Student Welfare Distribution Logs</span>
        <a href="{{ route('reports.redemption', ['role' => 'admin']) }}" class="btn btn-role btn-sm">
            <i class="bi bi-pie-chart-fill me-1"></i> Full Analytics & Charts
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Token ID</th>
                    <th>Allocated</th>
                    <th>Redeem Value</th>
                    <th>Token Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tokens as $index => $token)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $token->user->userName }}</td>
                        <td class="fw-bold">#{{ $token->tokenId }}</td>
                        <td>RM {{ number_format($token->tokenValue, 2) }}</td>
                        <td class="fw-bold">RM {{ number_format($token->tokenValue - $token->tokenBalance, 2) }}</td>
                        <td class="fw-bold text-success">RM {{ number_format($token->tokenBalance, 2) }}</td>
                        <td>
                            @if($token->tokenStatus === 'Active')
                                <span class="badge rounded-pill bg-success px-3">Active</span>
                            @elseif($token->tokenStatus === 'Used')
                                <span class="badge rounded-pill bg-secondary px-3">Used</span>
                            @else
                                <span class="badge rounded-pill bg-danger px-3">{{ $token->tokenStatus }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No token distribution records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Real-Time Redemption Audit Trail (Uses $auditLogs from TokenController) -->
@if(isset($auditLogs))
<div class="trust-card">
    <div class="trust-card-header">
        <span style="color: #0A1156;"><i class="bi bi-activity me-2"></i> System Redemption Audit Trail</span>
        <span class="badge bg-light text-dark border">{{ $auditLogs->count() }} Logs</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Audit ID</th>
                    <th>Student</th>
                    <th>Transaction Details</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auditLogs as $log)
                    <tr>
                        <td class="fw-bold">#{{ $log->reportId }}</td>
                        <td class="fw-semibold">{{ $log->user->userName ?? 'N/A' }}</td>
                        <td class="small text-muted">{{ $log->reportInfo }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">No audit trail entries recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection