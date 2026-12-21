<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Detail | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('EligibilityApproval._navbar')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Student Eligibility Detail</h1>
        <a href="{{ route('module2.approval.index', ['semester' => $eligibility->semester]) }}" class="btn btn-outline-secondary">Back to Approval List</a>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Student Information</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4"><strong>Name:</strong> {{ $eligibility->user->fullName ?? $eligibility->user->userName }}</div>
                <div class="col-md-4"><strong>Matric No:</strong> {{ $eligibility->user->matricNo ?? '-' }}</div>
                <div class="col-md-4"><strong>Email:</strong> {{ $eligibility->user->userEmail }}</div>
                <div class="col-md-4"><strong>Semester:</strong> {{ $eligibility->semester ?? '-' }}</div>
                <div class="col-md-4"><strong>Screening Result:</strong> {{ ucfirst($eligibility->screeningResult ?? 'N/A') }}</div>
                <div class="col-md-4"><strong>Approval Status:</strong> {{ ucfirst($eligibility->eligibilityStatus) }}</div>
                <div class="col-12"><strong>Screening Remarks:</strong> {{ $eligibility->screeningRemarks ?? '-' }}</div>
                <div class="col-12"><strong>Justification:</strong> {{ $eligibility->justification ?? '-' }}</div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Criteria Check Results</div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                <tr>
                    <th>Criterion</th>
                    <th>Required Rule</th>
                    <th>Student Value</th>
                    <th>Check</th>
                </tr>
                </thead>
                <tbody>
                @forelse($checks as $check)
                    <tr>
                        <td>{{ $check['label'] }}</td>
                        <td>{{ $check['rule'] }}</td>
                        <td>{{ $check['actual'] }}</td>
                        <td>
                            <span class="badge {{ $check['passed'] ? 'bg-success' : 'bg-danger' }}">
                                {{ $check['passed'] ? 'Pass' : 'Fail' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">No criteria check details available.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <a href="{{ route('module2.approval.justification', $eligibility->eligibilityId) }}" class="btn btn-primary">Review / Enter Justification</a>
</div>
</body>
</html>
