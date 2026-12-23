@extends('layouts.sidenav')

@section('role', 'petakom')
@section('title', 'PETAKOM Mart Token Redemption | TrustAid')
@section('header', 'Token Redemption')

@section('content')
<div class="trust-card trust-card-accent p-4 mb-4">
    <form id="verifyTokenForm" method="GET" action="{{ route('petakom.redemption') }}" class="row justify-content-center text-center g-3">
        <div class="col-md-6">
            <label class="form-label fw-bold text-success text-uppercase small">
                <i class="bi bi-qr-code-scan me-1"></i> Scan Student QR (Matric No) or Enter Manually
            </label>
            <input type="text" id="tokenSearchInput" name="tokenId" class="form-control form-control-lg text-center rounded-3 bg-light fw-bold" placeholder="e.g. CB22001 or 1001" value="{{ request('tokenId') }}" required>
        </div>
        <div class="col-12 d-flex justify-content-center flex-wrap gap-2">
            <button type="button" class="btn btn-outline-success px-4 py-2 fw-bold rounded-3" data-bs-toggle="modal" data-bs-target="#qrScannerModal">
                <i class="bi bi-camera me-1"></i> SCAN QR CODE
            </button>
            <button type="submit" class="btn btn-role px-5 py-2">
                <i class="bi bi-shield-check me-1"></i> VERIFY TOKEN
            </button>
        </div>
    </form>

    <!-- SRS Alternative Flows A1 & A2 (Fig 3.17 & Fig 3.18) -->
    @if(isset($validationError) && $validationError)
        <div class="mt-4 p-4 rounded-4 border bg-light text-center">
            @if(str_contains($validationError, 'already been fully used'))
                <span class="badge bg-warning text-dark fs-6 px-4 py-2 rounded-pill mb-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Validation Failed: Token Has Already Been Redeemed
                </span>
            @else
                <span class="badge bg-danger fs-6 px-4 py-2 rounded-pill mb-2">
                    <i class="bi bi-x-octagon-fill me-1"></i> Validation Failed: Token is Invalid or Expired
                </span>
            @endif
            <p class="text-muted small mb-0 mt-2">{{ $validationError }}</p>
        </div>
    @endif

    <!-- Valid Token Verification & Checkout (SRS Fig 3.10 & Fig 3.11) -->
    @if($token && !$validationError)
        <hr class="my-4">
        <div class="row g-4">
            <div class="col-md-5">
                <div class="p-4 rounded-4 bg-light border h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Verified Token Details</h6>
                        <span class="badge bg-success rounded-pill px-3">ACTIVE</span>
                    </div>
                    <table class="table table-borderless table-sm mb-0">
                        <tr><td class="text-muted">Token ID</td><td>: <strong>#{{ $token->tokenId }}</strong></td></tr>
                        <tr><td class="text-muted">Student</td><td>: <strong>{{ $token->user->userName }}</strong></td></tr>
                        @if(!empty($token->user->matricNo))
                            <tr><td class="text-muted">Matric No</td><td>: <strong>{{ $token->user->matricNo }}</strong></td></tr>
                        @endif
                        @if(isset($eligibility) && $eligibility)
                            <tr>
                                <td class="text-muted">Eligibility</td>
                                <td>: <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">{{ $eligibility->eligibilityStatus }}</span></td>
                            </tr>
                        @endif
                        <tr><td class="text-muted">Balance</td><td>: <strong class="text-success fs-6">RM {{ number_format($token->tokenBalance, 2) }}</strong></td></tr>
                        <tr><td class="text-muted">Expiry Date</td><td>: {{ \Carbon\Carbon::parse($token->expiryDate)->format('d/m/Y') }}</td></tr>
                        <tr><td class="text-muted">Allowed Items</td><td>: {{ $token->allocatedItem }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="col-md-7">
                <form method="POST" action="{{ route('petakom.process') }}" class="p-4 rounded-4 border bg-white h-100">
                    @csrf
                    <input type="hidden" name="tokenId" value="{{ $token->tokenId }}">
                    <h6 class="fw-bold text-success mb-3"><i class="bi bi-cart-check me-1"></i> Finalize Checkout Transaction</h6>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Selected Item Category</label>
                        <select name="productId" class="form-select rounded-3" required>
                            @foreach($products as $product)
                                <option value="{{ $product->productId }}">{{ $product->productName }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Total Grocery Amount (RM)</label>
                        <input type="number" step="0.01" min="0.01" max="{{ $token->tokenBalance }}" name="amountRedeem" class="form-control form-control-lg rounded-3" placeholder="0.00" required>
                        <div class="form-text">Maximum claimable balance: RM {{ number_format($token->tokenBalance, 2) }} (No cash change given).</div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-success fw-bold px-4 py-2 rounded-3">
                            <i class="bi bi-check2-circle me-1"></i> CONFIRM TRANSACTION
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>

<!-- Live Camera QR Scanner Modal -->
<div class="modal fade" id="qrScannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg text-center p-4">
            <h6 class="fw-bold text-success mb-1"><i class="bi bi-qr-code-scan me-1"></i> Scan Student Matric QR</h6>
            <p class="text-muted small mb-3">Point the camera at the student's TrustAid QR code</p>
            <div id="qr-reader" style="width: 100%; overflow: hidden;" class="rounded-3 border bg-light"></div>
            <button type="button" class="btn btn-outline-secondary mt-3 rounded-3" data-bs-dismiss="modal">Close Scanner</button>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrCode;
    const scannerModal = document.getElementById('qrScannerModal');

    scannerModal.addEventListener('shown.bs.modal', function () {
        html5QrCode = new Html5Qrcode("qr-reader");
        html5QrCode.start(
            { facingMode: "environment" },
            { fps: 10, qrbox: { width: 220, height: 220 } },
            (decodedText) => {
                document.getElementById('tokenSearchInput').value = decodedText.trim();
                html5QrCode.stop().then(() => {
                    document.getElementById('verifyTokenForm').submit();
                });
            }
        ).catch(err => console.error("Camera error:", err));
    });

    scannerModal.addEventListener('hidden.bs.modal', function () {
        if (html5QrCode && html5QrCode.isScanning) {
            html5QrCode.stop().catch(() => {});
        }
    });
</script>
@endpush
@endsection