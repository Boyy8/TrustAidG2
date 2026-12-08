@extends('layouts.module4')

@section('role', 'admin')
@section('title', 'Admin Welfare Monitoring | TrustAid')
@section('header', 'Token Redemption & Monitoring')

@section('content')
<div class="card shadow-sm p-3 mb-4">
    <h6 class="fw-bold mb-3" style="color: #0A1156;">Student Welfare Distribution Logs</h6>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No.</th>
                    <th>Student Name</th>
                    <th>Token ID</th>
                    <th>Redeem Value</th>
                    <th>Token Balance</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tokens as $index => $token)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $token->user->userName }}</td>
                        <td>#{{ $token->tokenId }}</td>
                        <td>RM {{ number_format($token->tokenValue - $token->tokenBalance, 2) }}</td>
                        <td>RM {{ number_format($token->tokenBalance, 2) }}</td>
                        <td><span class="badge bg-{{ $token->tokenStatus === 'Active' ? 'success' : 'secondary' }}">{{ $token->tokenStatus }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection