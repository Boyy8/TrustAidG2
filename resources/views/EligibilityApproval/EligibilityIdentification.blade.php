<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eligibility Identification & Screening | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0A1156;">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | Module 2 (Faculty Admin)</span>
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
        <h1 class="h3 mb-0">Eligibility Identification (Auto Screening)</h1>
        <form method="POST" action="{{ route('module2.screening.run') }}">
            @csrf
            <button type="submit" class="btn btn-primary" @disabled(!$activeCriteria)>Run Auto Screening</button>
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-header fw-semibold">Active Selection Criteria</div>
        <div class="card-body">
            @if($activeCriteria)
                <div class="row g-3">
                    <div class="col-md-2"><strong>Semester:</strong> {{ $activeCriteria->semester }}</div>
                    <div class="col-md-2"><strong>Max Income:</strong> {{ $activeCriteria->maxFamilyIncome !== null ? 'RM ' . number_format((float)$activeCriteria->maxFamilyIncome, 2) : 'Off' }}</div>
                    <div class="col-md-2"><strong>Min CGPA:</strong> {{ $activeCriteria->minCgpa !== null ? number_format((float)$activeCriteria->minCgpa, 2) : 'Off' }}</div>
                    <div class="col-md-2"><strong>Zakat:</strong> {{ ucfirst($activeCriteria->zakatRule) }}</div>
                    <div class="col-md-2"><strong>Scholarship:</strong> {{ ucfirst($activeCriteria->scholarshipRule) }}</div>
                    <div class="col-md-2"><strong>PTPTN:</strong> {{ ucfirst($activeCriteria->ptptnRule) }}</div>
                </div>
            @else
                <p class="text-danger mb-0">No active selection criteria configured. TD HEPA must set active criteria first.</p>
            @endif
        </div>
    </div>

    <form method="GET" action="{{ route('module2.screening.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <select name="semester" class="form-select">
                <option value="">All Semesters</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" @selected($selectedSemester === $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <select name="screeningResult" class="form-select">
                <option value="">All Results</option>
                <option value="eligible" @selected(request('screeningResult') === 'eligible')>Eligible</option>
                <option value="ineligible" @selected(request('screeningResult') === 'ineligible')>Ineligible</option>
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted">Total Screened</div>
                    <div class="h4 mb-0">{{ $eligibilities->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted">Eligible</div>
                    <div class="h4 text-success mb-0">{{ $eligibilities->where('screeningResult', 'eligible')->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted">Ineligible</div>
                    <div class="h4 text-danger mb-0">{{ $eligibilities->where('screeningResult', 'ineligible')->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>Student</th>
                    <th>Matric No</th>
                    <th>Family Income</th>
                    <th>CGPA</th>
                    <th>Screening Result</th>
                    <th>Approval Status</th>
                    <th>Remarks</th>
                </tr>
                </thead>
                <tbody>
                @forelse($eligibilities as $row)
                    <tr>
                        <td>{{ $row->user->fullName ?? $row->user->userName ?? 'N/A' }}</td>
                        <td>{{ $row->user->matricNo ?? '-' }}</td>
                        <td>{{ $row->financial && $row->financial->familyIncome !== null ? 'RM ' . number_format((float)$row->financial->familyIncome, 2) : 'Missing' }}</td>
                        <td>{{ $row->user && $row->user->cgpa !== null ? number_format((float)$row->user->cgpa, 2) : 'Missing' }}</td>
                        <td>
                            <span class="badge {{ $row->screeningResult === 'eligible' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($row->screeningResult ?? 'N/A') }}
                            </span>
                        </td>
                        <td><span class="badge bg-secondary">{{ ucfirst($row->eligibilityStatus) }}</span></td>
                        <td>{{ $row->screeningRemarks }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No screening records found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
