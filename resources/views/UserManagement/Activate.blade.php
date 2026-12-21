@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Set Your Password')
@section('content')
    <h2>Welcome, {{ $user->userName }}!</h2>
    <p class="sub">Set a password (at least 8 characters) to activate your account.</p>

    <form method="POST" action="{{ route('activation.store', $token) }}">
        @csrf
        <label for="password">New Password</label>
        <input type="password" id="password" name="password" required autofocus autocomplete="new-password">

        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">

        <button class="btn" type="submit">Activate Account</button>
    </form>
@endsection