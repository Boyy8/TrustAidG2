@extends('layouts.trustaid')

@section('title', 'PETAKOM Mart Outlet Transactions | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">PETAKOM Mart — Outlet Transaction Records</h4>
    <span class="badge bg-primary fs-6">Total Redeemed: RM {{ number_format($totalRedeemed, 2) }}</span>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tx ID</th>
                    <th>Token ID</th>
                    <th>Student Name</th>
                    <th>Item Category</th>
                    <th>Amount Deducted</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td>#{{ $tx->transactionId }}</td>
                        <td><span class="badge bg-secondary">#{{ $tx->tokenId }}</span></td>
                        <td>{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td class="fw-bold text-success">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions recorded at PETAKOM Mart yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection