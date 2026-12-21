@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Activate Account')
@section('content')
    <h2>Activate / Set Password</h2>
    <p class="sub">Enter your registered email and we'll send you a link to activate your account or set a new password.</p>

    <form method="POST" action="{{ route('activation.send') }}">
        @csrf
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your registered email" required autofocus>
        <button class="btn" type="submit">Send Link</button>
    </form>
    <a class="link" href="{{ route('login') }}">← Back to Login</a>
@endsection