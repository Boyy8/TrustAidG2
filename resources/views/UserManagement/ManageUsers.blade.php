@php
    $roleKey = ["Student"=>"student","PETAKOM Mart"=>"petakom","TD HEPA"=>"tdhepa","Admin"=>"admin"][auth()->user()->role->roleName ?? ""] ?? "admin";
@endphp
@extends("layouts.sidenav")
@section('title', 'TrustAid | Manage Users')
@section('role', 'admin')
@section('header', 'Manage Users')
@section('content')
    @include('UserManagement._alerts')
    <div class="trust-card trust-card-accent mb-4">
        <div class="trust-card-header"><span><i class="bi bi-people me-2"></i>All Accounts</span></div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->userName }}</td>
                        <td>{{ $u->userEmail }}</td>
                        <td>{{ $u->roleName }}</td>
                        <td><span class="badge rounded-pill {{ $u->isActive ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $u->isActive ? 'Active' : 'Not activated' }}</span></td>
                        <td class="text-nowrap">
                            <form class="d-inline" method="POST" action="{{ route('users.toggle', $u->userId) }}">@csrf
                                <button class="btn btn-sm btn-outline-secondary" type="submit">{{ $u->isActive ? 'Deactivate' : 'Activate' }}</button>
                            </form>
                            @unless ($u->isActive)
                                <form class="d-inline" method="POST" action="{{ route('users.resend', $u->userId) }}">@csrf
                                    <button class="btn btn-sm btn-role" type="submit">Resend link</button>
                                </form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="trust-card trust-card-accent">
        <div class="trust-card-header"><span><i class="bi bi-person-plus me-2"></i>Create New Account</span></div>
        <form method="POST" action="{{ route('users.store') }}" class="p-4">
            @csrf
            <div class="row g-3">
                <div class="col-md-3"><label class="form-label fw-semibold">Full Name</label><input type="text" name="userName" class="form-control" value="{{ old('userName') }}" required></div>
                <div class="col-md-3"><label class="form-label fw-semibold">Email</label><input type="email" name="userEmail" class="form-control" value="{{ old('userEmail') }}" required></div>
                <div class="col-md-3"><label class="form-label fw-semibold">Phone</label><input type="text" name="userPhoneNumber" class="form-control" value="{{ old('userPhoneNumber') }}"></div>
                <div class="col-md-3"><label class="form-label fw-semibold">Role</label>
                    <select name="roleId" class="form-select" required>
                        @foreach ($roles as $r) <option value="{{ $r->roleId }}">{{ $r->roleName }}</option> @endforeach
                    </select>
                </div>
            </div>
            <button class="btn btn-role mt-3" type="submit">Create &amp; Send Activation Email</button>
        </form>
    </div>
@endsection