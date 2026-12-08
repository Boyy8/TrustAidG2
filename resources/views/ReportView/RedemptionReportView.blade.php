@extends('layouts.module4')

@section('role', request('role', 'admin'))
@section('title', 'Redemption & Token Reports | TrustAid')
@section('header', 'Reporting & Monitoring')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <span class="text-muted small">Live Token Redemption & Welfare Usage Analytics</span>
    <a href="{{ route('reports.redemption.export', ['role' => request('role', 'admin')]) }}" class="btn btn-role btn-sm px-3">
        Download / Export Report
    </a>
</div>

<!-- Top Summary Row: Reports 3, 4 & 6 -->
<div class="row g-3 mb-4">
    <!-- Report 3: Claim Summary Report -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">3. Claim Summary Report (By Semester)</div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <small class="text-muted d-block">Total Redeemed Value</small>
                    <h3 class="page-heading mb-0">RM {{ number_format($grandTotalClaimed, 2) }}</h3>
                </div>
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Semester 1 (Sep–Dec):</span> <strong>RM {{ number_format($sem1Total, 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Semester 2 (Feb–Jun):</span> <strong>RM {{ number_format($sem2Total, 2) }}</strong>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <span>Semester 3 (Short Sem):</span> <strong>RM {{ number_format($sem3Total, 2) }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Report 4: Student Claim Status Report -->
    <div class="col-md-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">4. Student Claim Status Report</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Status</th><th class="text-end">No. of Students</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Claimed (Full)</td><td class="text-end fw-bold">{{ $claimedCount }}</td></tr>
                        <tr><td>Partial Claim</td><td class="text-end fw-bold">{{ $partialClaimCount }}</td></tr>
                        <tr><td>Not Yet Claimed</td><td class="text-end fw-bold">{{ $notYetClaimedCount }}</td></tr>
                        <tr class="table-secondary fw-bold">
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
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">6. Token Balance & Expiry Report</div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead class="table-light">
                        <tr><th>Status</th><th class="text-end">No. of Students</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Active (Valid)</td><td class="text-end text-success fw-bold">{{ $activeValidCount }}</td></tr>
                        <tr><td>Expiring Soon (&le;7 Days)</td><td class="text-end text-warning fw-bold">{{ $expiringSoonCount }}</td></tr>
                        <tr><td>Expired</td><td class="text-end text-danger fw-bold">{{ $expiredCount }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Middle Row: Reports 2 & 5 -->
<div class="row g-3 mb-4">
    <!-- Report 2: Student Token Usage Report -->
    <div class="col-md-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">2. Student Token Usage Report</div>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student Name</th>
                            <th>Allocated</th>
                            <th>Claimed</th>
                            <th>Balance</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($studentUsageReports as $row)
                            <tr>
                                <td>{{ $row['studentName'] }}</td>
                                <td>RM {{ number_format($row['allocated'], 2) }}</td>
                                <td>RM {{ number_format($row['claimed'], 2) }}</td>
                                <td><span class="badge bg-{{ $row['balance'] > 0 ? 'success' : 'secondary' }}">RM {{ number_format($row['balance'], 2) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Report 5: Item Redemption Report -->
    <div class="col-md-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">5. Item Redemption Report</div>
            <div class="table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th class="text-end">No. of Claims</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($itemReports as $item)
                            <tr>
                                <td>{{ $item->productName }}</td>
                                <td class="text-end fw-bold">{{ $item->transaction_logs_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Bottom Row: Report 1 (With Filter Search) -->
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>1. Redemption Transaction Report</span>
        <form method="GET" action="{{ route('reports.redemption') }}" class="d-flex gap-2 align-items-center">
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
            <button type="submit" class="btn btn-role btn-sm">Generate</button>
            @if(request()->filled('productId') || request()->filled('date'))
                <a href="{{ route('reports.redemption', ['role' => request('role', 'admin')]) }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Item(s)</th>
                    <th>Token Used</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactionReports as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td>RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">No logs found for the selected criteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection