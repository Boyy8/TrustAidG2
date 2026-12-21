<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profile | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg" style="background-color: #F5F500;">
    <div class="container">
        <span class="navbar-brand fw-bold text-dark">TrustAid | Student Portal</span>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('module2.student.password') }}" class="btn btn-sm btn-outline-dark">Change Password</a>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-dark">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width: 720px;">
    <h1 class="h3 mb-3">Complete Personal, Contact &amp; Bank Details</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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
                    <input type="text" id="bankName" name="bankName" class="form-control" value="{{ old('bankName', $student->bankName) }}" required>
                </div>
                <div class="mb-3">
                    <label for="bankAccountNumber" class="form-label">Bank Account Number</label>
                    @if($maskedBankAccount)
                        <div class="form-text mb-1">Current saved account: <strong>{{ $maskedBankAccount }}</strong> (leave blank to keep existing)</div>
                    @endif
                    <input type="text" id="bankAccountNumber" name="bankAccountNumber" class="form-control" @required(!$maskedBankAccount)>
                </div>
                <button type="submit" class="btn btn-primary">Save Profile</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
