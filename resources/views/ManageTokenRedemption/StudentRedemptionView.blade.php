@extends('layouts.trustaid')

@section('title', 'Student Digital Token & History | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">My Digital Assistance Token</h4>
        <small class="text-muted">Student: <strong>{{ $student->userName }}</strong> ({{ $student->userEmail }})</small>
    </div>
    <!-- Quick switcher for demo testing between Student 1 (Ahmad Tan) and Student 2 (Nur Aisyah) -->
    <div class="btn-group btn-group-sm">
        <a href="{{ route('student.redemption', 1) }}" class="btn btn-outline-primary {{ $student->userId == 1 ? 'active' : '' }}">Ahmad Tan</a>
        <a href="{{ route('student.redemption', 2) }}" class="btn btn-outline-primary {{ $student->userId == 2 ? 'active' : '' }}">Nur Aisyah</a>
    </div>
</div>

<!-- Allocated Digital Tokens -->
<div class="row g-3 mb-4">
    @forelse($tokens as $token)
        <div class="col-md-6">
            <div class="card shadow-sm border-primary h-100">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Digital Token #{{ $token->tokenId }}</span>
                    <span class="badge bg-{{ $token->tokenStatus === 'Active' ? 'success' : ($token->tokenStatus === 'Used' ? 'secondary' : 'danger') }}">
                        {{ $token->tokenStatus }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row text-center mb-3">
                        <div class="col-6 border-end">
                            <small class="text-muted d-block">Allocated Value</small>
                            <h5 class="fw-bold mb-0">RM {{ number_format($token->tokenValue, 2) }}</h5>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Remaining Balance</small>
                            <h5 class="fw-bold text-success mb-0">RM {{ number_format($token->tokenBalance, 2) }}</h5>
                        </div>
                    </div>
                    <p class="small mb-1"><strong>Usage Conditions:</strong> {{ $token->allocatedItem }} (PETAKOM Mart Only)</p>
                    <p class="small mb-0 text-muted"><strong>Valid Until:</strong> {{ \Carbon\Carbon::parse($token->expiryDate)->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">No digital tokens allocated yet.</div></div>
    @endforelse
</div>

<div class="row g-4">
    <!-- Step 4: Redemption Notifications -->
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Redemption Notifications</div>
            <div class="list-group list-group-flush">
                @forelse($notifications as $note)
                    <div class="list-group-item small">
                        <span class="badge bg-info text-dark mb-1">Receipt #{{ $note->reportId }}</span>
                        <p class="mb-0">{{ $note->reportInfo }}</p>
                    </div>
                @empty
                    <div class="list-group-item text-muted small py-3">No redemption notifications received yet.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Personal Redemption History -->
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">My Redemption History</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Token ID</th>
                            <th>Item Redeemed</th>
                            <th>Amount Used</th>
                            <th>Date & Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $tx)
                            <tr>
                                <td>#{{ $tx->tokenId }}</td>
                                <td>{{ $tx->product->productName }}</td>
                                <td class="fw-bold">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">You have not made any redemptions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection