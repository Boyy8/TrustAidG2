@extends('layouts.trustaid')

@section('title', 'PETAKOM Mart Redemption Counter | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">PETAKOM Mart — Token Verification & Redemption</h4>
    <a href="{{ route('petakom.transactions') }}" class="btn btn-outline-primary btn-sm">View Outlet Transactions</a>
</div>

@if(isset($validationError) && $validationError)
    <div class="alert alert-danger shadow-sm">
        <strong>Token Rejected:</strong> {{ $validationError }}
    </div>
@endif

<div class="row g-4">
    <!-- Step 1 & 2: Scan / Verify Student Token -->
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Step 1: Real-Time Token Verification</div>
            <div class="card-body">
                <form method="GET" action="{{ route('petakom.redemption') }}">
                    <label class="form-label small fw-bold">Enter or Scan Student Token ID</label>
                    <div class="input-group mb-2">
                        <input type="number" name="tokenId" class="form-control" placeholder="Try 1001 or 1002" value="{{ request('tokenId') }}" required>
                        <button type="submit" class="btn btn-primary">Verify Token</button>
                    </div>
                    <div class="form-text">Test IDs: <code>1001</code> (Ahmad Tan) or <code>1002</code> (Nur Aisyah)</div>
                </form>

                @if($token)
                    <hr>
                    <h6 class="fw-bold {{ !$validationError ? 'text-success' : 'text-danger' }}">
                        {{ !$validationError ? 'Verified Valid Token' : 'Invalid / Restricted Token' }}
                    </h6>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Student Name:</span> <strong>{{ $token->user->userName }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Eligibility Status:</span>
                            <span class="badge bg-{{ ($eligibility && $eligibility->eligibilityStatus === 'Approved') ? 'success' : 'danger' }}">
                                {{ $eligibility->eligibilityStatus ?? 'Not Approved' }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Usage Condition:</span> <span>{{ $token->allocatedItem }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Available Balance:</span> <strong class="text-primary">RM {{ number_format($token->tokenBalance, 2) }}</strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Expiry Date:</span> <span>{{ \Carbon\Carbon::parse($token->expiryDate)->format('d M Y') }}</span>
                        </li>
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Step 3: Process Redemption & Auto-Deduct -->
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Step 2: Process Redemption & Deduct Balance</div>
            <div class="card-body">
                @if($token && !$validationError)
                    <form method="POST" action="{{ route('petakom.process') }}">
                        @csrf
                        <input type="hidden" name="tokenId" value="{{ $token->tokenId }}">

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Select Approved Item Category</label>
                            <select name="productId" class="form-select" required>
                                @foreach($products as $product)
                                    <option value="{{ $product->productId }}">{{ $product->productName }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold small">Redemption Amount (RM)</label>
                            <input type="number" step="0.01" min="0.01" max="{{ $token->tokenBalance }}" name="amountRedeem" class="form-control" placeholder="e.g. 15.00" required>
                            <div class="form-text">Available limit: <strong>RM {{ number_format($token->tokenBalance, 2) }}</strong>. Balance is deducted automatically upon confirmation.</div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 fw-bold">Confirm Redemption & Send Receipt</button>
                    </form>
                @else
                    <div class="text-center py-5 text-muted">
                        <p class="mb-1 fw-bold">Counter Locked</p>
                        <small>Verify a valid, active student token on the left to enable redemption.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection