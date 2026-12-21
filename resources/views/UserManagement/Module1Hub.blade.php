@extends('UserManagement.authlayout')
@section('title', 'TrustAid | User & Access Management')
@section('cardclass', 'wide')
@section('content')
    <div class="top">
        <div>
            <h2>User &amp; Access Management</h2>
            <p class="sub">Welcome, {{ auth()->user()->userName }}. Manage students, accounts and reports.</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">@csrf
            <button class="btn btn-outline btn-sm" type="submit">Logout</button>
        </form>
    </div>

    <div class="grid">
        <a class="tile" href="{{ route('students.import') }}"><b>1. Upload Student Data</b><span>Upload the student list (CSV) with family income and financial aid.</span></a>
        <a class="tile" href="{{ route('students.notify') }}"><b>2. Set Criteria &amp; Notify</b><span>Identify eligible students and send activation emails.</span></a>
        <a class="tile" href="{{ route('users.index') }}"><b>3. Manage Users</b><span>Create staff accounts, activate / deactivate, resend links.</span></a>
        <a class="tile" href="{{ route('m1.reports') }}"><b>4. Reports</b><span>Shortlist, eligibility summary, criteria, notification log, access activity.</span></a>
        <a class="tile" href="{{ route('profile.edit') }}"><b>My Profile</b><span>Update your details and password.</span></a>
        <a class="tile" href="{{ route('admin.monitoring') }}"><b>Redemption Monitoring</b><span>Go to the Module 4 admin page.</span></a>
    </div>
@endsection