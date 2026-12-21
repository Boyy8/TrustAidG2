@extends('EligibilityApproval.layout')

@section('title', 'Eligibility Identification & Screening | TrustAid Module 2')
@section('role', 'admin')
@section('header', 'Eligibility Identification (Auto Screening)')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <form method="POST" action="{{ route('module2.screening.run') }}">
            @csrf
            <button type="submit" class="btn btn-role" @disabled(!$activeCriteria)>Run Auto Screening</button>
        </form>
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
@endsection
