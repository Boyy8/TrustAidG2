@extends('UserManagement.authlayout')
@section('title', 'TrustAid | Update Registration')
@section('content')
    <h2>Update Registration</h2>
    <p class="sub">Keep your details correct so your eligibility can be checked fairly.</p>

    <label>Name</label><input type="text" value="{{ $user->userName }}" disabled>
    <label>Matric No.</label><input type="text" value="{{ $user->matricNo ?? '-' }}" disabled>
    <label>Eligibility Status</label>
    <input type="text" value="{{ $elig->eligibilityStatus ?? 'Not yet checked' }}" disabled>

    <form method="POST" action="{{ route('registration.update') }}">
        @csrf @method('PUT')
        <label for="familyIncome">Family Income (RM / month)</label>
        <input type="number" step="0.01" min="0" id="familyIncome" name="familyIncome" value="{{ old('familyIncome', $fin->familyIncome ?? '') }}" required>

        <label for="financialAid">Financial Aid Received</label>
        <input type="text" id="financialAid" name="financialAid" value="{{ old('financialAid', $fin->financialAid ?? '') }}" placeholder="e.g. PTPTN, B40 Welfare, None" required>

        <button class="btn" type="submit">Save Registration Details</button>
    </form>
    <a class="link" href="{{ route('profile.edit') }}">Edit profile &amp; password</a>
    <a class="link" href="{{ auth()->user()->homeUrl() }}">← Back to my page</a>
@endsection