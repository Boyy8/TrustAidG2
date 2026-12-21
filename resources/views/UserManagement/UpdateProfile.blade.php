<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TrustAid | My Profile</title>
    <style>
        :root { --green:#176b4d; --green-dark:#0b4935; --bg:#f0f5f1; --text:#263b32; }
        * { margin:0; padding:0; box-sizing:border-box; font-family:'Segoe UI',Arial,sans-serif; }
        body { min-height:100vh; background:var(--bg); display:flex; align-items:center; justify-content:center; padding:25px; }
        .card { width:100%; max-width:560px; background:#fff; border-radius:18px; padding:40px; box-shadow:0 15px 50px rgba(0,0,0,.08); }
        .brand { font-size:28px; font-weight:800; letter-spacing:-1px; color:var(--green); margin-bottom:6px; }
        .brand span { color:#3fae7f; }
        h2 { color:var(--text); font-size:24px; margin:14px 0 8px; }
        h3 { color:var(--text); font-size:17px; margin:28px 0 14px; padding-top:22px; border-top:1px solid #eee; }
        .badge { display:inline-block; background:#e8f6ee; color:#14573f; padding:4px 12px; border-radius:20px; font-size:12px; font-weight:700; margin-bottom:20px; }
        label { display:block; font-weight:600; font-size:14px; margin-bottom:8px; color:#333; }
        input { width:100%; padding:13px 14px; border:1px solid #dedede; border-radius:9px; font-size:14px; margin-bottom:16px; outline:none; }
        input:focus { border-color:var(--green); box-shadow:0 0 0 3px rgba(23,107,77,.08); }
        input[disabled] { background:#f4f4f4; color:#888; }
        .btn { width:100%; padding:14px; background:var(--green); color:#fff; border:none; border-radius:9px; font-size:15px; font-weight:700; cursor:pointer; }
        .btn:hover { background:var(--green-dark); }
        .btn-outline { background:#fff; color:var(--green); border:1.5px solid var(--green); }
        .btn-outline:hover { background:var(--green); color:#fff; }
        .alert { padding:12px 14px; border-radius:9px; font-size:13px; margin-bottom:18px; line-height:1.6; }
        .ok { background:#e8f6ee; color:#14573f; border:1px solid #bfe3cf; }
        .err { background:#fdecee; color:#a52834; border:1px solid #f5c2c7; }
        .link { display:block; text-align:center; margin-top:22px; font-size:13px; color:var(--green); font-weight:600; text-decoration:none; }
    </style>
</head>
<body>
<div class="card">
    <div class="brand">Trust<span>Aid.</span></div>
    <h2>My Profile</h2>
    <span class="badge">{{ $user->role->roleName ?? 'User' }}</span>

    @if (session('status')) <div class="alert ok">{{ session('status') }}</div> @endif
    @if ($errors->any())
        <div class="alert err">
            @foreach ($errors->all() as $error) • {{ $error }}<br> @endforeach
        </div>
    @endif

    <!-- PROFILE DETAILS -->
    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <label>Email Address</label>
        <input type="text" value="{{ $user->userEmail }}" disabled>

        @if ($user->matricNo)
            <label>Matric No.</label>
            <input type="text" value="{{ $user->matricNo }}" disabled>
        @endif

        <label for="userName">Full Name</label>
        <input type="text" id="userName" name="userName" value="{{ old('userName', $user->userName) }}" required>

        <label for="userPhoneNumber">Phone Number</label>
        <input type="text" id="userPhoneNumber" name="userPhoneNumber" value="{{ old('userPhoneNumber', $user->userPhoneNumber) }}" required>

        <button class="btn" type="submit">Save Changes</button>
    </form>

    <!-- CHANGE PASSWORD -->
    <h3>Change Password</h3>
    <form method="POST" action="{{ route('profile.password') }}">
        @csrf
        @method('PUT')

        <label for="current_password">Current Password</label>
        <input type="password" id="current_password" name="current_password" required autocomplete="current-password">

        <label for="password">New Password (min. 8 characters)</label>
        <input type="password" id="password" name="password" required autocomplete="new-password">

        <label for="password_confirmation">Confirm New Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">

        <button class="btn btn-outline" type="submit">Change Password</button>
    </form>

    <a class="link" href="{{ auth()->user()->homeUrl() }}">← Back to my page</a>
</div>
</body>
</html>