@extends('EligibilityApproval.layout')

@section('title', 'Update Profile | TrustAid Module 2')
@section('role', 'student')
@section('header', 'Complete Personal, Contact & Bank Details')

@section('content')
    <div style="max-width: 720px;">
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
                <form method="POST" action="{{ route('module2.student.profile.update') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="fullName" class="form-label">Full Name</label>
                        <input type="text" id="fullName" name="fullName" class="form-control" value="{{ old('fullName', $student->fullName) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="userPhoneNumber" class="form-label">Phone Number</label>
                        <input type="text" id="userPhoneNumber" name="userPhoneNumber" class="form-control" value="{{ old('userPhoneNumber', $student->userPhoneNumber) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea id="address" name="address" rows="3" class="form-control" required>{{ old('address', $student->address) }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="bankName" class="form-label">Bank Name</label>
                        <input type="text" id="bankName" name="bankName" class="form-control" value="{{ old('bankName', $student->bankName) }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="bankAccountNumber" class="form-label">Bank Account Number</label>
                        @if($maskedBankAccount)
                            <div class="form-text mb-1">Current saved account: <strong>{{ $maskedBankAccount }}</strong> (leave blank to keep existing)</div>
                        @endif
                        <input type="text" id="bankAccountNumber" name="bankAccountNumber" class="form-control" @required(!$maskedBankAccount)>
                    </div>
                    <button type="submit" class="btn btn-role">Save Profile</button>
                </form>
            </div>
        </div>
    </div>
@endsection
