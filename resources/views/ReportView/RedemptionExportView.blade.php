@extends('layouts.sidenav')

@section('role', request('role', 'admin'))
@section('title', 'Export Redemption Report | TrustAid')
@section('header', 'Export Redemption Report')

@section('content')
<style>
    @media print {
        .sidebar, .role-pill, .no-print { display: none !important; }
        .main-wrapper { padding: 0 !important; }
        .trust-card { box-shadow: none !important; border: 1px solid #dee2e6 !important; }
    }
</style>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 no-print">
    <span class="text-muted small">Official Audit Statement Preview</span>
    <div class="d-flex gap-2">
        <a href="{{ route('reports.redemption.export', ['role' => request('role', 'admin'), 'download' => 'csv']) }}" class="btn btn-success btn-sm fw-bold px-3 rounded-3">
            <i class="bi bi-filetype-csv me-1"></i> Download CSV
        </a>
        <button onclick="window.print()" class="btn btn-role btn-sm px-3">
            <i class="bi bi-printer me-1"></i> Print / Save PDF
        </button>
        <a href="{{ route('reports.redemption', ['role' => request('role', 'admin')]) }}" class="btn btn-outline-secondary btn-sm px-3 rounded-3">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>
</div>

<div class="trust-card trust-card-accent">
    <div class="trust-card-header flex-wrap gap-2">
        <span><i class="bi bi-file-earmark-check me-2"></i> TrustAid — Faculty of Computing (UMPSA) Redemption Transaction Report</span>
        <span class="text-muted small fw-normal">Generated: {{ now()->format('d M Y, h:i A') }}</span>
    </div>

    <div class="p-3 bg-light border-bottom d-flex flex-wrap gap-3 small">
        <span>Total Redeemed: <strong class="text-success">RM {{ number_format($grandTotalClaimed, 2) }}</strong></span>
        <span>| Claimed: <strong>{{ $claimedCount }}</strong></span>
        <span>| Partial Claim: <strong>{{ $partialClaimCount }}</strong></span>
        <span>| Not Yet Claimed: <strong>{{ $notYetClaimedCount }}</strong></span>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-sm mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Token ID</th>
                    <th>Student Name</th>
                    <th>Item(s)</th>
                    <th class="text-end">Token Used</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactionReports as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-bold">#{{ $tx->tokenId }}</td>
                        <td>{{ $tx->user->userName ?? 'N/A' }}</td>
                        <td>{{ $tx->product->productName ?? 'N/A' }}</td>
                        <td class="text-end fw-bold">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No redemption records available to export.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection