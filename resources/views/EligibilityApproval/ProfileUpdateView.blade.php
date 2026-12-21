@extends('EligibilityApproval.layout')

@section('title', 'Update Profile | TrustAid Module 2')
@section('role', 'student')
@section('header', 'Complete Personal, Contact & Bank Details')

@section('content')
    @php
        $banks = [
            'Maybank',
            'CIMB Bank',
            'Bank Islam',
            'RHB Bank',
            'Public Bank',
            'Hong Leong Bank',
            'AmBank',
            'Bank Rakyat',
            'BSN',
            'Affin Bank',
            'Alliance Bank',
            'OCBC Bank',
            'HSBC Bank',
            'Standard Chartered',
            'Agrobank',
        ];
        $selectedBank = old('bankName', $student->bankName);
        if ($selectedBank && !in_array($selectedBank, $banks, true)) {
            $banks[] = $selectedBank;
        }
        $isComplete = $student->profileCompletedAt !== null;
    @endphp

    <div style="max-width: 720px;">
        <div class="mb-3">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
                <span class="text-success">Step 1: Change Password ✓</span>
                <span class="{{ $isComplete ? 'text-success' : 'text-primary' }}">Step 2: Complete Profile {{ $isComplete ? '✓' : '' }}</span>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar {{ $isComplete ? 'bg-success' : 'bg-warning' }}" role="progressbar" style="width: {{ $isComplete ? 100 : 75 }}%;"></div>
            </div>
        </div>

        @if($isComplete)
            <div class="alert alert-success d-flex justify-content-between align-items-center">
                <span><strong>Profile Complete!</strong> Your personal, contact, and bank details are saved.</span>
                <a href="{{ route('student.redemption', $student->userId) }}" class="btn btn-sm btn-success">Go to Token Redemption &rarr;</a>
            </div>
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
                        <select id="bankName" name="bankName" class="form-select" required>
                            <option value="">-- Select Bank --</option>
                            @foreach($banks as $bank)
                                <option value="{{ $bank }}" @selected($selectedBank === $bank)>{{ $bank }}</option>
                            @endforeach
                        </select>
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
