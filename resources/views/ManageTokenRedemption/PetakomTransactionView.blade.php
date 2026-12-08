@extends('layouts.module4')

@section('role', 'petakom')
@section('title', 'PETAKOM Mart Transactions | TrustAid')
@section('header', 'Transaction')

@section('content')
<div class="card shadow-sm p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Token ID</th>
                    <th>Student Name</th>
                    <th>Item Category</th>
                    <th>Date & Time</th>
                    <th class="text-end">Total RM</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $index => $tx)
                    <tr>
                        <td>{{ $index + 1 }}.</td>
                        <td>#{{ $tx->tokenId }}</td>
                        <td>{{ $tx->user->userName }}</td>
                        <td>{{ $tx->product->productName }}</td>
                        <td>{{ \Carbon\Carbon::parse($tx->timeRedeem)->format('d/m/Y H:i') }}</td>
                        <td class="text-end fw-bold">{{ number_format($tx->amountRedeem, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No transactions recorded yet.</td></tr>
                @endforelse
            </tbody>
            <tfoot class="table-light fw-bold">
                <tr>
                    <td colspan="5">Total RM</td>
                    <td class="text-end text-success">{{ number_format($totalRedeemed, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection