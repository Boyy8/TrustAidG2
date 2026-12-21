@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Manage Users')
@section('cardclass', 'wide')
@section('content')
    <h2>Manage Users</h2>
    <p class="sub">Activate or deactivate accounts, resend activation links, or create a new staff account.</p>

    <div class="scroll">
    <table>
        <tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr>
        @foreach ($users as $u)
            <tr>
                <td>{{ $u->userName }}</td>
                <td>{{ $u->userEmail }}</td>
                <td>{{ $u->roleName }}</td>
                <td><span class="pill {{ $u->isActive ? 'p-green' : 'p-grey' }}">{{ $u->isActive ? 'Active' : 'Not activated' }}</span></td>
                <td>
                    <form class="inline" method="POST" action="{{ route('users.toggle', $u->userId) }}">@csrf
                        <button class="btn btn-outline btn-sm" type="submit">{{ $u->isActive ? 'Deactivate' : 'Activate' }}</button>
                    </form>
                    @unless ($u->isActive)
                        <form class="inline" method="POST" action="{{ route('users.resend', $u->userId) }}">@csrf
                            <button class="btn btn-sm" type="submit">Resend link</button>
                        </form>
                    @endunless
                </td>
            </tr>
        @endforeach
    </table>
    </div>

    <h3>Create New Account</h3>
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="grid">
            <div><label>Full Name</label><input type="text" name="userName" value="{{ old('userName') }}" required></div>
            <div><label>Email</label><input type="email" name="userEmail" value="{{ old('userEmail') }}" required></div>
            <div><label>Phone</label><input type="text" name="userPhoneNumber" value="{{ old('userPhoneNumber') }}"></div>
            <div><label>Role</label>
                <select name="roleId" required>
                    @foreach ($roles as $r) <option value="{{ $r->roleId }}">{{ $r->roleName }}</option> @endforeach
                </select>
            </div>
        </div>
        <button class="btn" type="submit" style="max-width:320px">Create &amp; Send Activation Email</button>
    </form>

    <a class="link" href="{{ route('module1.hub') }}">← Back to Module 1</a>
@endsection