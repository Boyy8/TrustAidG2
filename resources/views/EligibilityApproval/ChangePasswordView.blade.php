@extends('EligibilityApproval.layout')

@section('title', 'Change Password | TrustAid Module 2')
@section('role', 'student')
@section('header', 'Change Password')

@section('content')
    <div style="max-width: 600px;">
        <div class="mb-3">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
                <span class="text-primary">Step 1: Change Password</span>
                <span class="text-muted">Step 2: Complete Profile</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-warning" role="progressbar" style="width: 50%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
        </div>

        @if($student->mustChangePassword)
            <div class="alert alert-warning">You must change your temporary password before accessing your profile.</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('module2.student.password.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="current_password" class="form-label">Current / Temporary Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password (minimum 8 characters)</label>
                        <input type="password" id="password" name="password" class="form-control" minlength="8" required>
                    </div>
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" minlength="8" required>
                    </div>
                    <button type="submit" class="btn btn-role">Update Password</button>
                </form>
            </div>
        </div>
    </div>
@endsection
