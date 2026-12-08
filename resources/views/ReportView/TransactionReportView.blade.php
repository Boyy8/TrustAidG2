@extends('layouts.trustaid')

@section('title', 'Filtered Transaction Report | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">Detailed Redemption Transaction Report</h4>
    <a href="{{ route('reports.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Dashboard</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('reports.transactions') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Filter by Item Category</label>
                <select name="productId" class="form-select form-select-sm">
                    <option value="">All Categories</option>
                    @foreach($products as $product)
                        <option value="{{ $product->productId }}" {{ request('productId') == $product->productId ? 'selected' : '' }}>
                            {{ $product->productName }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Filter by Date</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ request('date') }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary btn-sm">Apply Filter</button>
                <a href="{{ route('reports.transactions') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Tx ID</th>
                    <th>Token ID</th>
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
                        <td>#{{ $tx->transactionId }}</td>
                        <td>#{{ $tx->tokenId }}</td>
                        <td>{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td class="fw-bold">RM {{ number_format($tx->amountRedeem, 2) }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No matching transactions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection