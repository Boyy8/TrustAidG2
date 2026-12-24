@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | User & Access Management')
@section('role', 'admin')
@section('header', 'User & Access Management')
@section('content')
    @include('UserManagement._alerts')
    @php
        $tiles = [
            ['students.import', 'bi-upload',        '1. Upload Student Data',    'Upload the student list (CSV) with family income and financial aid.'],
            ['students.notify', 'bi-envelope-check','2. Set Criteria & Notify',  'Identify eligible students and send activation emails.'],
            ['users.index',     'bi-people',        '3. Manage Users',           'Create staff accounts, activate / deactivate, resend links.'],
            ['m1.reports',      'bi-clipboard-data','4. Reports',                'Shortlist, eligibility summary, criteria, notification log, access activity.'],
        ];
    @endphp
    <div class="row g-3">
        @foreach ($tiles as [$r, $icon, $title, $text])
            <div class="col-md-6 col-xl-3">
                <a href="{{ route($r) }}" class="trust-card trust-card-accent p-4 d-block h-100 text-decoration-none text-reset">
                    <div class="stat-icon-box mb-3"><i class="bi {{ $icon }}"></i></div>
                    <div class="fw-bold mb-1" style="color: var(--accent-color)">{{ $title }}</div>
                    <small class="text-muted">{{ $text }}</small>
                </a>
            </div>
        @endforeach
    </div>
@endsection