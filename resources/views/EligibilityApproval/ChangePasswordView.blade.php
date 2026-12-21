<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg" style="background-color: #F5F500;">
    <div class="container">
        <span class="navbar-brand fw-bold text-dark">TrustAid | Student Portal</span>
        <div class="d-flex align-items-center gap-3">
            <span class="text-dark">{{ $student->userName }}</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-dark">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4" style="max-width: 600px;">
    <h1 class="h3 mb-3">Change Password</h1>

    @if($student->mustChangePassword)
        <div class="alert alert-warning">You must change your temporary password before accessing your profile.</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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
                    <label for="password" class="form-label">New Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
