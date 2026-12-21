<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approved Students by Semester | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #F96302;">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | PETAKOM Advisor (Read Only)</span>
        <div class="d-flex align-items-center gap-3 text-white">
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
        <h1 class="h3 mb-0">Approved Students by Semester</h1>
        <span class="badge bg-success fs-6">Total Approved: {{ $approvedList->count() }}</span>
    </div>

    <form method="GET" action="{{ route('module2.approved.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <select name="semester" class="form-select">
                <option value="">All Semesters</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" @selected($selectedSemester === $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Matric No</th>
                    <th>Email</th>
                    <th>Semester</th>
                    <th>Verified Date</th>
                    <th>Profile Completed</th>
                </tr>
                </thead>
                <tbody>
                @forelse($approvedList as $row)
                    <tr>
                        <td>{{ $row->user->fullName ?? $row->user->userName ?? 'N/A' }}</td>
                        <td>{{ $row->user->matricNo ?? '-' }}</td>
                        <td>{{ $row->user->userEmail ?? '-' }}</td>
                        <td>{{ $row->semester ?? '-' }}</td>
                        <td>{{ $row->verificationDate?->format('Y-m-d') ?? '-' }}</td>
                        <td>
                            @if($row->user && $row->user->profileCompletedAt)
                                <span class="badge bg-success">Completed</span>
                            @else
                                <span class="badge bg-secondary">Incomplete</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No approved students found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
