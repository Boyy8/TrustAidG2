@extends('layouts.trustaid')

@section('title', 'TD HEPA Token Oversight & Logs | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">TD HEPA & PETAKOM Advisor — Token Usage Monitoring</h4>
    <a href="{{ route('reports.dashboard') }}" class="btn btn-primary btn-sm">Open Full Reports</a>
</div>

<!-- Student Token Usage Summary -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Student Token Allocation & Claimed Balance</div>
    <div class="table-responsive">
        <table class="table table-sm table-striped mb-0">
            <thead class="table-light">
                <tr>
                    <th>Token ID</th>
                    <th>Student Name</th>
                    <th>Allocated</th>
                    <th>Total Claimed</th>
                    <th>Remaining Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($studentUsages as $token)
                    <tr>
                        <td>#{{ $token->tokenId }}</td>
                        <td>{{ $token->user->userName }}</td>
                        <td>RM {{ number_format($token->tokenValue, 2) }}</td>
                        <td class="text-primary fw-bold">RM {{ number_format($token->tokenValue - $token->tokenBalance, 2) }}</td>
                        <td class="text-success fw-bold">RM {{ number_format($token->tokenBalance, 2) }}</td>
                        <td><span class="badge bg-{{ $token->tokenStatus === 'Active' ? 'success' : 'secondary' }}">{{ $token->tokenStatus }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Detailed Redemption Logs -->
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">All Student Redemption Logs</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Item(s)</th>
                    <th>Token Used</th>
                    <th>Date & Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td>RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No redemption logs recorded.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection