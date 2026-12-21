<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eligibility Approval | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0A1156;">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | Module 2 (Faculty Admin)</span>
        <div class="d-flex align-items-center gap-3 text-white">
            <a href="{{ route('module2.screening.index') }}" class="btn btn-sm btn-outline-light">Screening</a>
            <span>{{ auth()->user()->userName ?? '' }}</span>
            <form method="POST" action="{{ route('logout') }}" class="m-0">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-light">Logout</button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Eligibility Review &amp; Approval</h1>
        <form method="POST" action="{{ route('module2.approval.notify') }}">
            @csrf
            @if($selectedSemester)
                <input type="hidden" name="semester" value="{{ $selectedSemester }}">
            @endif
            <button type="submit" class="btn btn-primary">Confirm &amp; Notify Approved</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <form method="GET" action="{{ route('module2.approval.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <select name="semester" class="form-select">
                <option value="">All Semesters</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" @selected($selectedSemester === $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="pending" @selected($selectedStatus === 'pending')>Pending</option>
                <option value="approved" @selected($selectedStatus === 'approved')>Approved</option>
                <option value="rejected" @selected($selectedStatus === 'rejected')>Rejected</option>
                <option value="all" @selected($selectedStatus === 'all')>All Statuses</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Student</th>
                    <th>Semester</th>
                    <th>Screening Result</th>
                    <th>Approval Status</th>
                    <th>Notification</th>
                    <th>Justification</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($eligibilities as $row)
                    <tr>
                        <td>{{ $row->user->fullName ?? $row->user->userName ?? 'N/A' }}</td>
                        <td>{{ $row->semester ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $row->screeningResult === 'eligible' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($row->screeningResult ?? 'N/A') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $row->eligibilityStatus === 'approved' ? 'bg-success' : ($row->eligibilityStatus === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($row->eligibilityStatus) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $row->notificationStatus === 'sent' ? 'bg-success' : ($row->notificationStatus === 'failed' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $row->notificationStatus)) }}
                            </span>
                        </td>
                        <td>{{ $row->justification ?? '-' }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('module2.approval.student', $row->eligibilityId) }}" class="btn btn-sm btn-outline-info">Details</a>
                            @if($row->screeningResult === 'eligible' && $row->eligibilityStatus === 'pending')
                                <form method="POST" action="{{ route('module2.approval.decide', $row->eligibilityId) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="decision" value="approved">
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                            @endif
                            @if($row->eligibilityStatus === 'approved' && $row->notificationStatus === 'failed')
                                <form method="POST" action="{{ route('module2.approval.resend', $row->eligibilityId) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning">Resend</button>
                                </form>
                            @endif
                            <a href="{{ route('module2.approval.justification', $row->eligibilityId) }}" class="btn btn-sm btn-outline-primary">
                                {{ $row->eligibilityStatus === 'pending' ? 'Review / Reject' : 'Justification' }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No records found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
