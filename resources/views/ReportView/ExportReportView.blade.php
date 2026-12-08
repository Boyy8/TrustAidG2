@extends('layouts.trustaid')

@section('title', 'Export Official Reports | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Official Management Report Preview & Export</h4>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('reports.export', ['download' => 'csv']) }}" class="btn btn-success">Download CSV</a>
        <button onclick="window.print()" class="btn btn-primary">Print / Save as PDF</button>
        <a href="{{ route('reports.dashboard') }}" class="btn btn-outline-secondary">Back</a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <strong>TrustAid — Faculty of Computing (UMPSA) Official Redemption Audit Report</strong>
        <span class="float-end text-muted small">Generated: {{ now()->format('d M Y, h:i A') }}</span>
    </div>
    <div class="card-body">
        <p class="small text-muted">
            Total Redeemed: <strong>RM {{ number_format($grandTotalClaimed, 2) }}</strong> |
            Fully Claimed Students: <strong>{{ $claimedCount }}</strong> |
            Partial Claims: <strong>{{ $partialClaimCount }}</strong> |
            Unclaimed: <strong>{{ $notYetClaimedCount }}</strong>
        </p>
        <div class="table-responsive">
            <table class="table table-bordered table-sm mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No.</th>
                        <th>Token ID</th>
                        <th>Student Name</th>
                        <th>Item Category</th>
                        <th>Amount Redeemed</th>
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
                        <tr><td colspan="6" class="text-center text-muted py-3">No records available to export.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection