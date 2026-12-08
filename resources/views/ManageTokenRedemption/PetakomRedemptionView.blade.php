@extends('layouts.module4')

@section('role', 'petakom')
@section('title', 'PETAKOM Mart Token Redemption | TrustAid')
@section('header', 'Token Redemption')

@section('content')
<div class="card shadow-sm p-4 mb-4">
    <form method="GET" action="{{ route('petakom.redemption') }}" class="row justify-content-center text-center g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold text-success">ENTER TOKEN ID (OR SCAN BARCODE)</label>
            <input type="number" name="tokenId" class="form-control form-control-lg text-center bg-light" placeholder="e.g. 1001 or 1002" value="{{ request('tokenId') }}" required>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-role px-5 py-2">VERIFY TOKEN</button>
        </div>
    </form>

    @if(isset($validationError) && $validationError)
        <div class="mt-4 p-4 border rounded bg-white text-center shadow-sm">
            @if(str_contains($validationError, 'already been fully used'))
                <span class="badge bg-warning text-dark fs-6 px-4 py-2 mb-2">Validation Failed: Token Has Already Been Redeemed</span>
            @else
                <span class="badge bg-danger fs-6 px-4 py-2 mb-2">Validation Failed: Token is Invalid or Expired</span>
            @endif
            <p class="text-muted small mb-0 mt-2">{{ $validationError }}</p>
        </div>
    @endif

    @if($token && !$validationError)
        <hr class="my-4">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="p-3 border rounded bg-light h-100">
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td>Token ID</td><td>: <strong>#{{ $token->tokenId }}</strong></td></tr>
                        <tr><td>Student</td><td>: <strong>{{ $token->user->userName }}</strong></td></tr>
                        <tr><td>Token Status</td><td>: <span class="badge bg-success px-3">ACTIVE</span></td></tr>
                        <tr><td>Balance</td><td>: <strong class="text-success">RM {{ number_format($token->tokenBalance, 2) }}</strong></td></tr>
                        <tr><td>Expiry Date</td><td>: {{ \Carbon\Carbon::parse($token->expiryDate)->format('d/m/Y') }}</td></tr>
                        <tr><td>Allocated Item</td><td>: {{ $token->allocatedItem }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="col-md-7">
                <form method="POST" action="{{ route('petakom.process') }}" class="p-3 border rounded bg-white h-100">
                    @csrf
                    <input type="hidden" name="tokenId" value="{{ $token->tokenId }}">
                    <h6 class="fw-bold text-success mb-3">Checkout Redemption</h6>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Item Category</label>
                        <select name="productId" class="form-select" required>
                            @foreach($products as $product)
                                <option value="{{ $product->productId }}">{{ $product->productName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Total Amount (RM)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $token->tokenBalance }}" name="amountRedeem" class="form-control" placeholder="0.00" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success fw-bold px-4">CONFIRM TRANSACTION</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection