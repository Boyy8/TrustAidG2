@extends('layouts.module4')

@section('role', request('role', 'admin'))
@section('title', 'Export Redemption Report | TrustAid')
@section('header', 'Export Redemption Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">Official Audit Statement Preview</span>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('reports.redemption.export', ['role' => request('role', 'admin'), 'download' => 'csv']) }}" class="btn btn-success fw-bold">Download CSV</a>
        <button onclick="window.print()" class="btn btn-role">Print / Save PDF</button>
        <a href="{{ route('reports.redemption', ['role' => request('role', 'admin')]) }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>TrustAid — Faculty of Computing (UMPSA) Redemption Transaction Report</strong>
        <span class="float-end text-muted small">Generated: {{ now()->format('d M Y, h:i A') }}</span>
    </div>
    <div class="card-body">
        <p class="small text-muted">
            Total Redeemed: <strong>RM {{ number_format($grandTotalClaimed, 2) }}</strong> |
            Claimed: <strong>{{ $claimedCount }}</strong> |
            Partial Claim: <strong>{{ $partialClaimCount }}</strong> |
            Not Yet Claimed: <strong>{{ $notYetClaimedCount }}</strong>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Token ID</th>
                        <th>Student Name</th>
                        <th>Item(s)</th>
                        <th>Token Used</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactionReports as $index => $tx)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>#{{ $tx->tokenId }}</td>
                            <td>{{ $tx->user->userName }}</td>
                            <td>{{ $tx->product->productName }}</td>
                            <td>RM {{ number_format($tx->amountRedeem, 2) }}</td>
                            <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No redemption records available to export.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection