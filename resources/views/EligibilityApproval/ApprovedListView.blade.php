@extends('EligibilityApproval.layout')

@section('title', 'Approved Students by Semester | TrustAid Module 2')
@section('role', 'advisor')
@section('header', 'Approved Students by Semester')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span class="badge bg-success fs-6">Total Approved: {{ $approvedList->count() }}</span>
        <a href="{{ route('module2.approved.index', array_filter(['semester' => $selectedSemester, 'export' => 'csv'])) }}" class="btn btn-outline-success btn-sm">
            Download CSV
        </a>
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
            <button type="submit" class="btn btn-role">Filter</button>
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
@endsection
