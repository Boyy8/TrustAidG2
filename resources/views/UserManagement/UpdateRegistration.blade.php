@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | My Registration')
@section('role', $roleKey)
@section('header', 'My Registration')
@section('content')
    @include('UserManagement._alerts')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header"><span><i class="bi bi-person-vcard me-2"></i>Student Information</span></div>
                <div class="p-4">
                    <div class="mb-3"><label class="form-label fw-semibold">Name</label><input type="text" class="form-control" value="{{ $user->userName }}" disabled></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Matric No.</label><input type="text" class="form-control" value="{{ $user->matricNo ?? '-' }}" disabled></div>
                    <div class="mb-1"><label class="form-label fw-semibold">Eligibility Status</label><input type="text" class="form-control" value="{{ $elig->eligibilityStatus ?? 'Not yet checked' }}" disabled></div>
                    <small class="text-muted">To change your name or phone number, use <a href="{{ route('profile.edit') }}">My Profile</a>.</small>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header"><span><i class="bi bi-cash-coin me-2"></i>Financial Details</span></div>
                <form method="POST" action="{{ route('registration.update') }}" class="p-4">
                    @csrf @method('PUT')
                    <p class="text-muted small">Keep these correct so your eligibility can be checked fairly.</p>
                    <div class="mb-3">
                        <label for="familyIncome" class="form-label fw-semibold">Family Income (RM / month)</label>
                        <input type="number" step="0.01" min="0" id="familyIncome" name="familyIncome" class="form-control" value="{{ old('familyIncome', $fin->familyIncome ?? '') }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="financialAid" class="form-label fw-semibold">Financial Aid Received</label>
                        <input type="text" id="financialAid" name="financialAid" class="form-control" value="{{ old('financialAid', $fin->financialAid ?? '') }}" placeholder="e.g. PTPTN, B40 Welfare, None" required>
                    </div>
                    <button type="submit" class="btn btn-role">Save Registration Details</button>
                </form>
            </div>
        </div>
    </div>
@endsection