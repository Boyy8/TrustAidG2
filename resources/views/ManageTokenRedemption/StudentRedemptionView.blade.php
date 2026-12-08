@extends('layouts.module4')

@section('role', 'student')
@section('title', 'Student Token Redemption | TrustAid')
@section('header', 'Token Redemption')

@section('content')
<div class="mb-3 d-flex justify-content-between align-items-center">
    <span class="text-muted">Logged in as: <strong>{{ $student->userName }}</strong></span>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('student.redemption', 1) }}" class="btn btn-outline-dark {{ $student->userId == 1 ? 'active' : '' }}">Ahmad Tan</a>
        <a href="{{ route('student.redemption', 2) }}" class="btn btn-outline-dark {{ $student->userId == 2 ? 'active' : '' }}">Nur Aisyah</a>
    </div>
</div>

@if($tokens->isNotEmpty())
    @php $activeToken = $tokens->first(); @endphp
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm h-100 p-3">
                <h6 class="fw-bold mb-3">TOKEN DETAILS</h6>
                <table class="table table-borderless table-sm mb-0">
                    <tr><td class="text-muted">Token ID</td><td>: <strong>#{{ $activeToken->tokenId }}</strong></td></tr>
                    <tr><td class="text-muted">Token Value RM</td><td>: {{ number_format($activeToken->tokenValue, 2) }}</td></tr>
                    <tr><td class="text-muted">Expired Date</td><td>: {{ \Carbon\Carbon::parse($activeToken->expiryDate)->format('d/m/Y') }}</td></tr>
                    <tr><td class="text-muted">Balance</td><td>: <strong class="text-success">RM {{ number_format($activeToken->tokenBalance, 2) }}</strong></td></tr>
                    <tr><td class="text-muted">Status</td><td>: <span class="badge bg-{{ $activeToken->tokenStatus === 'Active' ? 'success' : 'secondary' }}">{{ $activeToken->tokenStatus }}</span></td></tr>
                </table>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm h-100 p-3">
                <h6 class="fw-bold mb-3">ELIGIBLE ITEM</h6>
                <p class="small text-muted mb-2">Allocated Category: <strong>{{ $activeToken->allocatedItem }}</strong></p>
                <ol class="small mb-0">
                    <li>Food Pack (Eggs, Bread, Instant Noodles, Milk)</li>
                    <li>Daily Necessity (Tissue, Bath Soap)</li>
                    <li>Stationery (Pen, Exercise Book)</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="text-center mb-4">
        <button type="button" class="btn btn-role px-4 py-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#barcodeModal">
            SHOW TOKEN BARCODE
        </button>
    </div>

    <!-- Token Barcode Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center p-4">
                <h5 class="fw-bold mb-3">TOKEN BARCODE</h5>
                <div class="my-3 py-3 border rounded bg-light">
                    <div style="font-family: 'Courier New', monospace; font-size: 2.2rem; letter-spacing: 3px; font-weight: 900;">
                        ||||| |||| ||| ||||| || ||||
                    </div>
                    <div class="fw-bold mt-2">TOKEN ID: {{ $activeToken->tokenId }}</div>
                </div>
                <div>
                    <button type="button" class="btn btn-role px-4" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">My Redemption History</div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr><th>Token ID</th><th>Item Redeemed</th><th>Amount Used</th><th>Date & Time</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td>#{{ $tx->tokenId }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td>RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-3">No redemption transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection