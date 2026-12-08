@extends('layouts.trustaid')

@section('title', 'PETAKOM Mart Settlement Report | TrustAid')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">PETAKOM Mart — Vendor Sales & Settlement Summary</h4>
    <a href="{{ route('reports.dashboard') }}" class="btn btn-outline-secondary btn-sm">&larr; Back to Dashboard</a>
</div>

<div class="alert alert-primary d-flex justify-content-between align-items-center">
    <span><strong>Total Payable Settlement to PETAKOM Mart:</strong></span>
    <span class="fs-5 fw-bold">RM {{ number_format($totalSettlement, 2) }}</span>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Product ID</th>
                    <th>Item Category</th>
                    <th class="text-center">Total Redemptions</th>
                    <th class="text-end">Total Value Claimed (RM)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itemSales as $item)
                    <tr>
                        <td>#{{ $item->productId }}</td>
                        <td class="fw-bold">{{ $item->productName }}</td>
                        <td class="text-center">{{ $item->transaction_logs_count }}</td>
                        <td class="text-end fw-bold text-success">RM {{ number_format($item->transaction_logs_sum_amount_redeem ?? 0, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection