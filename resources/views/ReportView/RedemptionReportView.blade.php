@extends('layouts.module4')

@section('role', request('role', 'admin'))
@section('title', 'Redemption & Token Reports | TrustAid')
@section('header', 'Reporting & Monitoring')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <span class="text-muted small">Real-Time Welfare Distribution, Budget Utilization & Category Analytics</span>
    <a href="{{ route('reports.redemption.export', ['role' => request('role', 'admin')]) }}" class="btn btn-role btn-sm px-4">
        <i class="bi bi-download me-1"></i> Download / Export Report
    </a>
</div>

<!-- Percent Spending Wheel Charts Row (SRS Fig 3.34 & Fig 3.38) -->
<div class="row g-4 mb-4">
    <!-- Wheel Chart 1: Cumulative Welfare Budget Utilization (TA-UC-06-RQ-15) -->
    <div class="col-md-6">
        <div class="trust-card trust-card-accent h-100">
            <div class="trust-card-header">
                <span><i class="bi bi-pie-chart-fill me-2"></i> Cumulative Welfare Budget Utilization</span>
                <span class="badge bg-primary rounded-pill">{{ $budgetSpentPercent }}% Utilized</span>
            </div>
            <div class="p-4 d-flex align-items-center justify-content-around flex-wrap gap-3">
                <div style="width: 190px; height: 190px; position: relative;">
                    <canvas id="budgetWheelChart"></canvas>
                    <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none;">
                        <span class="fw-extrabold fs-4">{{ $budgetSpentPercent }}%</span>
                        <small class="text-muted" style="font-size: 0.72rem;">SPENT</small>
                    </div>
                </div>
                <div class="small">
                    <div class="mb-2">
                        <span class="text-muted d-block">Total Budget Pool</span>
                        <strong class="fs-5">RM {{ number_format($totalAllocatedPool, 2) }}</strong>
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-circle-fill text-primary me-1"></i> Budget Spend:
                        <strong>RM {{ number_format($grandTotalClaimed, 2) }}</strong>
                    </div>
                    <div>
                        <i class="bi bi-circle-fill text-info me-1"></i> Remaining Pool:
                        <strong>RM {{ number_format($totalRemainingPool, 2) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Wheel Chart 2: Item Category Spending Breakdown (TA-UC-06-RQ-11, Fig 3.34) -->
    <div class="col-md-6">
        <div class="trust-card trust-card-accent h-100">
            <div class="trust-card-header">
                <span><i class="bi bi-donut-chart me-2"></i> Item Category Spending Wheel</span>
                <span class="badge bg-light text-dark border">By Category (RM)</span>
            </div>
            <div class="p-4 d-flex align-items-center justify-content-around flex-wrap gap-3">
                <div style="width: 190px; height: 190px;">
                    <canvas id="categoryWheelChart"></canvas>
                </div>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    @foreach($itemReports as $item)
                        <li>
                            <strong>{{ $item->productName }}:</strong>
                            RM {{ number_format($item->transaction_logs_sum_amount_redeem ?? 0, 2) }}
                            <span class="text-muted">({{ $item->transaction_logs_count }} claims)</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Top Summary Row: Reports 3, 4 & 6 -->
<div class="row g-4 mb-4">
    <!-- Report 3: Claim Summary Report (Matches Poster Wheel Chart) -->
    @php
        $sem1Pct = $grandTotalClaimed > 0 ? round(($sem1Total / $grandTotalClaimed) * 100) : 0;
        $sem2Pct = $grandTotalClaimed > 0 ? round(($sem2Total / $grandTotalClaimed) * 100) : 0;
        $sem3Pct = $grandTotalClaimed > 0 ? round(($sem3Total / $grandTotalClaimed) * 100) : 0;
    @endphp
    <div class="col-md-4">
        <div class="trust-card h-100">
            <div class="trust-card-header">3. Claim Summary (Semester)</div>
            <div class="p-3 d-flex align-items-center justify-content-around gap-2">
                <div style="width: 120px; height: 120px; position: relative; flex-shrink: 0;">
                    <canvas id="semesterWheelChart"></canvas>
                    <div style="position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; pointer-events: none; text-align: center;">
                        <small class="text-muted" style="font-size: 0.62rem;">Total</small>
                        <strong style="font-size: 0.78rem;">RM {{ number_format($grandTotalClaimed, 0) }}</strong>
                    </div>
                </div>
                <ul class="list-unstyled small mb-0 d-flex flex-column gap-1">
                    <li><i class="bi bi-circle-fill text-success me-1"></i> Sem 1: <strong>RM {{ number_format($sem1Total, 0) }}</strong> ({{ $sem1Pct }}%)</li>
                    <li><i class="bi bi-circle-fill text-primary me-1"></i> Sem 2: <strong>RM {{ number_format($sem2Total, 0) }}</strong> ({{ $sem2Pct }}%)</li>
                    <li><i class="bi bi-circle-fill text-warning me-1"></i> Sem 3: <strong>RM {{ number_format($sem3Total, 0) }}</strong> ({{ $sem3Pct }}%)</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Report 4: Student Claim Status Report -->
    <div class="col-md-4">
        <div class="trust-card h-100">
            <div class="trust-card-header">4. Student Claim Status</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Status</th><th class="text-end">Students</th></tr></thead>
                    <tbody>
                        <tr><td>Claimed (Full)</td><td class="text-end fw-bold">{{ $claimedCount }}</td></tr>
                        <tr><td>Partial Claim</td><td class="text-end fw-bold">{{ $partialClaimCount }}</td></tr>
                        <tr><td>Not Yet Claimed</td><td class="text-end fw-bold">{{ $notYetClaimedCount }}</td></tr>
                        <tr class="table-light fw-bold">
                            <td>Total Students</td>
                            <td class="text-end">{{ $claimedCount + $partialClaimCount + $notYetClaimedCount }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report 6: Token Balance & Expiry Report -->
    <div class="col-md-4">
        <div class="trust-card h-100">
            <div class="trust-card-header">6. Token Balance & Expiry</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Status</th><th class="text-end">Tokens</th></tr></thead>
                    <tbody>
                        <tr><td>Active (Valid)</td><td class="text-end text-success fw-bold">{{ $activeValidCount }}</td></tr>
                        <tr><td>Expiring Soon (&le;7d)</td><td class="text-end text-warning fw-bold">{{ $expiringSoonCount }}</td></tr>
                        <tr><td>Expired</td><td class="text-end text-danger fw-bold">{{ $expiredCount }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Middle Row: Reports 2 & 5 -->
<div class="row g-4 mb-4">
    <div class="col-md-7">
        <div class="trust-card h-100">
            <div class="trust-card-header">2. Student Token Usage Report</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Student Name</th><th>Allocated</th><th>Claimed</th><th>Balance</th></tr></thead>
                    <tbody>
                        @foreach($studentUsageReports as $row)
                            <tr>
                                <td class="fw-semibold">{{ $row['studentName'] }}</td>
                                <td>RM {{ number_format($row['allocated'], 2) }}</td>
                                <td>RM {{ number_format($row['claimed'], 2) }}</td>
                                <td><span class="badge rounded-pill bg-{{ $row['balance'] > 0 ? 'success' : 'secondary' }}">RM {{ number_format($row['balance'], 2) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="trust-card h-100">
            <div class="trust-card-header">5. Item Redemption Report</div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead><tr><th>Item Category</th><th class="text-end">Claims</th></tr></thead>
                    <tbody>
                        @foreach($itemReports as $item)
                            <tr>
                                <td class="fw-semibold">{{ $item->productName }}</td>
                                <td class="text-end fw-bold">{{ $item->transaction_logs_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Report 1 (With Filter Search & SRS A1 Empty Notice) -->
<div class="trust-card">
    <div class="trust-card-header flex-wrap gap-2">
        <span>1. Redemption Transaction Report</span>
        <form method="GET" action="{{ route('reports.redemption') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="hidden" name="role" value="{{ request('role', 'admin') }}">
            <select name="productId" class="form-select form-select-sm" style="width: auto;">
                <option value="">All Items</option>
                @foreach($products as $product)
                    <option value="{{ $product->productId }}" {{ request('productId') == $product->productId ? 'selected' : '' }}>
                        {{ $product->productName }}
                    </option>
                @endforeach
            </select>
            <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}" style="width: auto;">
            <button type="submit" class="btn btn-role btn-sm">Generate Report</button>
            @if(request()->filled('productId') || request()->filled('date'))
                <a href="{{ route('reports.redemption', ['role' => request('role', 'admin')]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>No.</th><th>Student Name</th><th>Item(s)</th><th>Token Used</th><th>Date</th></tr>
            </thead>
            <tbody>
                @forelse($transactionReports as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td class="fw-bold">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td class="text-muted">{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">
                            <div class="text-muted mb-2"><i class="bi bi-search fs-4 d-block mb-1"></i>No logs found for the selected criteria.</div>
                            <a href="{{ route('reports.redemption', ['role' => request('role', 'admin')]) }}" class="btn btn-sm btn-outline-secondary">Reset Filters</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
    new Chart(document.getElementById('budgetWheelChart'), {
        type: 'doughnut',
        data: {
            labels: ['Budget Spend (RM)', 'Remaining Pool (RM)'],
            datasets: [{
                data: [{{ $grandTotalClaimed }}, {{ $totalRemainingPool }}],
                backgroundColor: ['#4f46e5', '#5eead4'],
                borderWidth: 0
            }]
        },
        options: { cutout: '72%', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('categoryWheelChart'), {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($itemReports->pluck('productName')) !!},
            datasets: [{
                data: {!! json_encode($itemReports->map(fn($i) => $i->transaction_logs_sum_amount_redeem ?? 0)) !!},
                backgroundColor: ['#f97316', '#3b82f6', '#8b5cf6', '#f43f5e', '#14b8a6'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: { cutout: '65%', plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('semesterWheelChart'), {
        type: 'doughnut',
        data: {
            labels: ['Sem 1', 'Sem 2', 'Sem 3'],
            datasets: [{
                data: [{{ $sem1Total }}, {{ $sem2Total }}, {{ $sem3Total }}],
                backgroundColor: ['#198754', '#0d6efd', '#ffc107'],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: { cutout: '68%', plugins: { legend: { display: false } } }
    });
</script>
@endpush
@endsection