@extends('layouts.module4')

@section('role', 'petakom')
@section('title', 'PETAKOM Mart Transactions | TrustAid')
@section('header', 'Transaction')

@section('content')
<!-- Summary KPI Row -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-receipt-cutoff"></i></div>
            <div>
                <small class="text-muted d-block">Total Completed Redemptions</small>
                <h4 class="fw-extrabold mb-0">{{ $transactions->count() }} <span class="fs-6 fw-normal text-muted">Transactions</span></h4>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center gap-3">
            <div class="stat-icon-box"><i class="bi bi-cash-coin"></i></div>
            <div>
                <small class="text-muted d-block">Total Redeemed Amount</small>
                <h4 class="fw-extrabold mb-0 text-success">RM {{ number_format($totalRedeemed, 2) }}</h4>
            </div>
        </div>
    </div>
</div>

<!-- Transactions Table Card -->
<div class="trust-card trust-card-accent">
    <div class="trust-card-header">
        <span class="text-success"><i class="bi bi-list-ul me-2"></i> PETAKOM Mart Redemption History</span>
        <a href="{{ route('petakom.redemption') }}" class="btn btn-role btn-sm">
            <i class="bi bi-plus-circle me-1"></i> New Redemption
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Token ID</th>
                    <th>Student Name</th>
                    <th>Item Category</th>
                    <th>Date & Time</th>
                    <th class="text-end">Total RM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}.</td>
                        <td class="fw-bold">#{{ $tx->tokenId }}</td>
                        <td class="fw-semibold">{{ $tx->user->userName }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $tx->product->productName }}</span></td>
                        <td class="text-muted small">{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                        <td class="text-end fw-bold">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            No transactions recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="5">Total Redeemed (RM)</td>
                    <td class="text-end text-success fs-6">RM {{ number_format($totalRedeemed, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection