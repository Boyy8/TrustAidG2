@extends('EligibilityApproval.layout')

@section('title', 'Eligibility Identification & Screening | TrustAid Module 2')
@section('role', 'admin')
@section('header', 'Eligibility Identification (Auto Screening)')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills">
            <li class="nav-item">
                <a class="nav-link {{ !$missingOnly && $selectedResult === '' ? 'active' : '' }}"
                   href="{{ route('module2.screening.index', array_filter(['semester' => $selectedSemester])) }}">All</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ !$missingOnly && $selectedResult === 'eligible' ? 'active' : '' }}"
                   href="{{ route('module2.screening.index', array_filter(['semester' => $selectedSemester, 'screeningResult' => 'eligible'])) }}">Eligible</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ !$missingOnly && $selectedResult === 'ineligible' ? 'active' : '' }}"
                   href="{{ route('module2.screening.index', array_filter(['semester' => $selectedSemester, 'screeningResult' => 'ineligible'])) }}">Ineligible</a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ $missingOnly ? 'active' : '' }}"
                   href="{{ route('module2.screening.index', array_filter(['semester' => $selectedSemester, 'missing_data' => 1])) }}">
                    Missing Data <span class="badge bg-light text-dark ms-1">{{ $missingDataCount }}</span>
                </a>
            </li>
        </ul>

        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('module2.screening.run') }}">
                @csrf
                <button type="submit" class="btn btn-role" @disabled(!$activeCriteria)>Run Auto Screening</button>
            </form>
            <a href="{{ route('module2.approval.index', array_filter(['semester' => $selectedSemester])) }}" class="btn btn-outline-primary">
                Proceed to Approval &rarr;
            </a>
        </div>
    </div>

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
                <option value="eligible" @selected($selectedResult === 'eligible')>Eligible</option>
                <option value="ineligible" @selected($selectedResult === 'ineligible')>Ineligible</option>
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
                    <div class="text-muted">Total Shown</div>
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
                    <th>Checks &amp; Remarks</th>
                </tr>
                </thead>
                <tbody>
                @forelse($eligibilities as $row)
                    @php
                        $c = $row->criteria;
                        $incOk = !$c || $c->maxFamilyIncome === null || ($row->financial && $row->financial->familyIncome !== null && (float)$row->financial->familyIncome <= (float)$c->maxFamilyIncome);
                        $cgpaOk = !$c || $c->minCgpa === null || ($row->user && $row->user->cgpa !== null && (float)$row->user->cgpa >= (float)$c->minCgpa);
                    @endphp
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
                        <td>
                            <div class="d-flex flex-wrap gap-1 mb-1">
                                <span class="badge {{ $incOk ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    Income {{ $incOk ? '✓' : '✗' }}
                                </span>
                                <span class="badge {{ $cgpaOk ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    CGPA {{ $cgpaOk ? '✓' : '✗' }}
                                </span>
                            </div>
                            <small class="text-muted">{{ $row->screeningRemarks }}</small>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No screening records found. Click <strong>Run Auto Screening</strong> above to screen students.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
