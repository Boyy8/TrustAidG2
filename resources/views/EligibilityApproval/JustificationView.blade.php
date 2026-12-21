<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Justification | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
@include('EligibilityApproval._navbar')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Approval / Rejection Justification</h1>
        <a href="{{ route('module2.approval.index', ['semester' => $eligibility->semester]) }}" class="btn btn-outline-secondary">Back to Approval List</a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-1"><strong>Student:</strong> {{ $eligibility->user->fullName ?? $eligibility->user->userName }}</p>
            <p class="mb-1"><strong>Semester:</strong> {{ $eligibility->semester ?? '-' }}</p>
            <p class="mb-1"><strong>Screening Result:</strong> {{ ucfirst($eligibility->screeningResult ?? 'N/A') }}</p>
            <p class="mb-1"><strong>Screening Remarks:</strong> {{ $eligibility->screeningRemarks ?? '-' }}</p>
            <p class="mb-0"><strong>Current Status:</strong> {{ ucfirst($eligibility->eligibilityStatus) }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-semibold">Decision &amp; Justification</div>
        <div class="card-body">
            <form method="POST" action="{{ route('module2.approval.decide', $eligibility->eligibilityId) }}">
                @csrf
                <div class="mb-3">
                    <label for="decision" class="form-label">Decision</label>
                    <select id="decision" name="decision" class="form-select" required>
                        <option value="approved" @selected(old('decision', $eligibility->eligibilityStatus) === 'approved')>Approve</option>
                        <option value="rejected" @selected(old('decision', $eligibility->eligibilityStatus) === 'rejected')>Reject</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="justification" class="form-label">Justification (required when rejecting or overriding an ineligible result)</label>
                    <textarea id="justification" name="justification" rows="4" class="form-control">{{ old('justification', $eligibility->justification) }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Decision</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
