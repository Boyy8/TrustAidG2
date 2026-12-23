@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | My Profile')
@section('role', $roleKey)
@section('header', 'My Profile')
@section('content')
    @include('UserManagement._alerts')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header">
                    <span><i class="bi bi-person-circle me-2"></i>Personal Details</span>
                    <span class="badge rounded-pill text-bg-light border">{{ $user->role->roleName ?? 'User' }}</span>
                </div>
                <form method="POST" action="{{ route('profile.update') }}" class="p-4">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="text" class="form-control" value="{{ $user->userEmail }}" disabled>
                    </div>
                    @if ($user->matricNo)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Matric No.</label>
                            <input type="text" class="form-control" value="{{ $user->matricNo }}" disabled>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label for="userName" class="form-label fw-semibold">Full Name</label>
                        <input type="text" id="userName" name="userName" class="form-control" value="{{ old('userName', $user->userName) }}" required>
                    </div>
                    <div class="mb-4">
                        <label for="userPhoneNumber" class="form-label fw-semibold">Phone Number</label>
                        <input type="text" id="userPhoneNumber" name="userPhoneNumber" class="form-control" value="{{ old('userPhoneNumber', $user->userPhoneNumber) }}" required>
                    </div>
                    <button type="submit" class="btn btn-role w-100">Save Changes</button>
                </form>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="trust-card trust-card-accent h-100">
                <div class="trust-card-header"><span><i class="bi bi-shield-lock me-2"></i>Change Password</span></div>
                <form method="POST" action="{{ route('profile.password') }}" class="p-4">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="current_password" class="form-label fw-semibold">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">New Password <small class="text-muted">(min. 8 characters)</small></label>
                        <input type="password" id="password" name="password" class="form-control" required autocomplete="new-password">
                    </div>
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-role w-100">Change Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection