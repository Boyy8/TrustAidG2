@extends('layouts.module4')

@section('role', 'tdhepa')
@section('title', 'TD HEPA Welfare Distribution | TrustAid')
@section('header', 'Welfare Distribution')

@section('content')
<div class="card shadow-sm p-3">
    <h6 class="fw-bold mb-3" style="color: #F96302;">Student Welfare Distribution Logs</h6>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Token ID</th>
                    <th>Allocated</th>
                    <th>Redeem Value</th>
                    <th>Token Balance</th>
                </tr>
            </thead>
            <tbody>
                @foreach($studentUsages as $index => $token)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $token->user->userName }}</td>
                        <td>#{{ $token->tokenId }}</td>
                        <td>RM {{ number_format($token->tokenValue, 2) }}</td>
                        <td class="fw-bold">RM {{ number_format($token->tokenValue - $token->tokenBalance, 2) }}</td>
                        <td class="fw-bold text-success">RM {{ number_format($token->tokenBalance, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection