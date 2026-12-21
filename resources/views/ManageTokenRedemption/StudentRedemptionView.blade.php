@extends('layouts.module4')

@section('role', 'student')
@section('title', 'Student Token Redemption | TrustAid')
@section('header', 'Token Redemption')

@section('content')
@guest
<div class="trust-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <span class="small text-muted"><i class="bi bi-person-circle me-1"></i> Active Student Preview: <strong>{{ $student->userName }}</strong></span>
    <div class="btn-group btn-group-sm">
        <a href="{{ route('student.redemption', 1) }}" class="btn btn-outline-dark {{ $student->userId == 1 ? 'active' : '' }}">Ahmad Tan</a>
        <a href="{{ route('student.redemption', 2) }}" class="btn btn-outline-dark {{ $student->userId == 2 ? 'active' : '' }}">Nur Aisyah</a>
    </div>
</div>
@endguest

@if($tokens->isNotEmpty())
    @php
        $activeToken = $tokens->first();
        $spentAmount = max(0, $activeToken->tokenValue - $activeToken->tokenBalance);
        $spentPercent = $activeToken->tokenValue > 0 ? round(($spentAmount / $activeToken->tokenValue) * 100, 1) : 0;
        $remainingPercent = max(0, 100 - $spentPercent);
    @endphp

    <div class="row g-4 mb-4">
        <!-- Digital Token Wallet Card -->
        <div class="col-lg-5">
            <div class="digital-token-card h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill">
                            <i class="bi bi-shield-fill-check me-1"></i> {{ strtoupper($activeToken->tokenStatus) }} TOKEN
                        </span>
                        <span class="opacity-75 small fw-semibold">ID: #{{ $activeToken->tokenId }}</span>
                    </div>
                    <small class="text-uppercase opacity-75 d-block">Available Balance</small>
                    <h1 class="display-5 fw-bold mb-1" style="color: #F5F500;">RM {{ number_format($activeToken->tokenBalance, 2) }}</h1>
                    <p class="small opacity-75 mb-4">of RM {{ number_format($activeToken->tokenValue, 2) }} allocated allowance</p>
                </div>

                <div>
                    <div class="d-flex justify-content-between small opacity-75 border-top border-secondary pt-3 mb-3">
                        <span><i class="bi bi-calendar-event me-1"></i> Valid Until:</span>
                        <strong class="text-white">{{ \Carbon\Carbon::parse($activeToken->expiryDate)->format('d M Y') }}</strong>
                    </div>
                    <button type="button" class="btn btn-role w-100 py-2" data-bs-toggle="modal" data-bs-target="#barcodeModal">
                        <i class="bi bi-upc-scan me-2"></i> SHOW TOKEN BARCODE
                    </button>
                </div>
            </div>
        </div>

        <!-- Percent Spending Wheel Chart (SRS Table 3.4 Remaining Balance Progress Ring) -->
        <div class="col-lg-4">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header">
                    <span><i class="bi bi-pie-chart-fill me-2"></i> Token Spending Wheel</span>
                    <span class="badge bg-dark rounded-pill">{{ $spentPercent }}% Used</span>
                </div>
                <div class="p-3 d-flex flex-column align-items-center justify-content-center" style="min-height: 240px;">
                    <div style="width: 175px; height: 175px; position: relative;">
                        <canvas id="studentSpendingWheel"></canvas>
                        <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                            <span class="fw-extrabold fs-4">{{ $spentPercent }}%</span>
                            <small class="text-muted" style="font-size: 0.72rem;">SPENT</small>
                        </div>
                    </div>
                    <div class="d-flex gap-3 mt-3 small">
                        <span><i class="bi bi-circle-fill text-warning me-1"></i> Spent: <strong>RM {{ number_format($spentAmount, 2) }}</strong></span>
                        <span><i class="bi bi-circle-fill text-dark me-1"></i> Left: <strong>RM {{ number_format($activeToken->tokenBalance, 2) }}</strong></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Eligible Items Card (SRS Fig 3.6) -->
        <div class="col-lg-3">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header">
                    <span><i class="bi bi-bag-check-fill me-2"></i> Eligible Items</span>
                </div>
                <div class="p-3">
                    <div class="p-2 rounded-3 bg-light small mb-3">
                        Category: <strong>{{ $activeToken->allocatedItem }}</strong>
                    </div>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Eggs, Bread & Instant Noodles</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Fresh Milk & Dry Food</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Tissue & Bath Soap</li>
                        <li><i class="bi bi-check2-circle text-success me-2"></i>Pens & Exercise Books</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

        <!-- Token QR Modal -->
    <div class="modal fade" id="barcodeModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg text-center p-4">
                <h5 class="fw-bold mb-1">DIGITAL TOKEN QR CODE</h5>
                <p class="text-muted small mb-3">Present this QR code at the PETAKOM Mart counter</p>
                <div class="my-2 py-4 px-3 border rounded-4 bg-light d-flex flex-column align-items-center">
                    <div id="studentQrCode" class="p-2 bg-white rounded-3 shadow-sm"></div>
                    <div class="fw-bold mt-3">
                        {{ $student->matricNo ? 'MATRIC NO: ' . $student->matricNo : 'TOKEN ID: #' . $activeToken->tokenId }}
                    </div>
                </div>
                <div class="mt-3">
                    <button type="button" class="btn btn-role px-5" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script>
        new Chart(document.getElementById('studentSpendingWheel'), {
            type: 'doughnut',
            data: {
                labels: ['Spent (RM)', 'Remaining (RM)'],
                datasets: [{
                    data: [{{ $spentAmount }}, {{ $activeToken->tokenBalance }}],
                    backgroundColor: ['#F5D000', '#1e293b'],
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: {
                cutout: '72%',
                plugins: { legend: { display: false } }
            }
        });

        new QRCode(document.getElementById("studentQrCode"), {
            text: "{{ $student->matricNo ?? $activeToken->tokenId }}",
            width: 180,
            height: 180,
            colorDark: "#0f172a",
            colorLight: "#ffffff"
        });
    </script>
    @endpush
@endif

<!-- Step 4 Poster Requirement: Student Redemption Notifications -->
<div class="trust-card mb-4">
    <div class="trust-card-header">
        <span><i class="bi bi-bell-fill me-2 text-warning"></i> Redemption Notifications</span>
        <span class="badge bg-light text-dark border">{{ $notifications->count() }} Alerts</span>
    </div>
    <div class="list-group list-group-flush">
        @forelse($notifications as $note)
            <div class="list-group-item d-flex align-items-start gap-2 small py-3">
                <i class="bi bi-check-circle-fill text-success mt-1"></i>
                <div>{{ $note->reportInfo }}</div>
            </div>
        @empty
            <div class="p-4 text-center text-muted small">No redemption notifications yet.</div>
        @endforelse
    </div>
</div>

<!-- Student Redemption History -->
<div class="trust-card">
    <div class="trust-card-header">
        <span><i class="bi bi-clock-history me-2"></i> My Redemption History</span>
        <span class="badge bg-light text-dark border">{{ $transactions->count() }} Transactions</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Token ID</th><th>Item Redeemed</th><th>Amount Used</th><th>Date & Time</th></tr>
            </thead>
            <tbody>
                @forelse($transactions as $tx)
                    <tr>
                        <td class="fw-bold">#{{ $tx->tokenId }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td class="fw-bold text-danger">- RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td class="text-muted small">{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d M Y, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">No redemption transactions yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection