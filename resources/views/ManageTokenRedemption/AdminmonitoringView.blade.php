@extends('layouts.trustaid')

@section('title', 'Admin Token Monitoring & Audit Trail | TrustAid')

@section('content')
<h4 class="fw-bold mb-3">Faculty Admin — System Token Monitoring & Audit Records</h4>

<div class="row g-4">
    <!-- Token Lifecycle Table -->
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Issued Digital Tokens Status</div>
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Token ID</th>
                            <th>Student</th>
                            <th>Balance</th>
                            <th>Expiry Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tokens as $token)
                            <tr>
                                <td>#{{ $token->tokenId }}</td>
                                <td>{{ $token->user->userName }}</td>
                                <td>RM {{ number_format($token->tokenBalance, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($token->expiryDate)->format('d M Y') }}</td>
                                <td>
                                    <span class="badge bg-{{ $token->tokenStatus === 'Active' ? 'success' : ($token->tokenStatus === 'Used' ? 'secondary' : 'danger') }}">
                                        {{ $token->tokenStatus }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- System Audit Trail (Reports Table) -->
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Transaction & Notification Audit Log</div>
            <div class="list-group list-group-flush">
                @forelse($auditLogs as $log)
                    <div class="list-group-item small">
                        <div class="d-flex justify-content-between">
                            <strong>Audit #{{ $log->reportId }} (Tx #{{ $log->transactionId }})</strong>
                            <span class="text-muted">{{ $log->user->userName ?? 'Student' }}</span>
                        </div>
                        <p class="mb-0 mt-1 text-secondary">{{ $log->reportInfo }}</p>
                    </div>
                @empty
                    <div class="list-group-item text-muted small py-3">No audit logs generated yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection