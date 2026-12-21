@extends('layouts.module4')

@section('role', 'tdhepa')
@section('title', 'TD HEPA Welfare Distribution | TrustAid')
@section('header', 'Welfare Distribution')

@section('content')
@php
    $totalStudents = $studentUsages->count();
    $totalAllocated = $studentUsages->sum('tokenValue');
    $totalSpent = $totalAllocated - $studentUsages->sum('tokenBalance');
@endphp

<!-- KPI Summary Cards (SRS Fig 3.13) -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-people-fill"></i></div>
            <div>
                <small class="text-muted d-block">Total Approved Tokens</small>
                <h4 class="fw-extrabold mb-0">{{ $totalStudents }} <span class="fs-6 fw-normal text-muted">Students</span></h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-cash-stack"></i></div>
            <div>
                <small class="text-muted d-block">Total Token Value Spend</small>
                <h4 class="fw-extrabold mb-0" style="color: #F96302;">RM {{ number_format($totalSpent, 2) }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-piggy-bank-fill"></i></div>
            <div>
                <small class="text-muted d-block">Remaining Pool Balance</small>
                <h4 class="fw-extrabold mb-0 text-success">RM {{ number_format($studentUsages->sum('tokenBalance'), 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Welfare Distribution Logs (SRS Fig 3.14) -->
<div class="trust-card trust-card-accent">
    <div class="trust-card-header">
        <span style="color: #F96302;"><i class="bi bi-list-check me-2"></i> Student Welfare Distribution Logs</span>
        <a href="{{ route('reports.redemption', ['role' => 'tdhepa']) }}" class="btn btn-role btn-sm">View Budget Wheel Chart</a>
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
                </tr>
            </thead>
            <tbody>
                @forelse($studentUsages as $index => $token)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $token->user->userName }}</td>
                        <td>#{{ $token->tokenId }}</td>
                        <td>RM {{ number_format($token->tokenValue, 2) }}</td>
                        <td class="fw-bold">RM {{ number_format($token->tokenValue - $token->tokenBalance, 2) }}</td>
                        <td class="fw-bold text-success">RM {{ number_format($token->tokenBalance, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No student welfare distribution records found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection