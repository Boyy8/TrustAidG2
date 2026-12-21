<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selection Criteria Setting | TrustAid Module 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #F96302;">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | Module 2 (TD HEPA)</span>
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
    <h1 class="h3 mb-4">Selection Criteria Setting</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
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

    <div class="card mb-4">
        <div class="card-header fw-semibold">Currently Active Criteria</div>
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
                <p class="text-muted mb-0">No active selection criteria configured yet.</p>
            @endif
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header fw-semibold">Set New Selection Criteria</div>
        <div class="card-body">
            <form method="POST" action="{{ route('module2.criteria.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="semester" class="form-label">Semester</label>
                        <input type="text" id="semester" name="semester" class="form-control" value="{{ old('semester', '2026/2027-1') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label for="maxFamilyIncome" class="form-label">Maximum Family Income (RM, leave blank to switch off)</label>
                        <input type="number" step="0.01" min="0" id="maxFamilyIncome" name="maxFamilyIncome" class="form-control" value="{{ old('maxFamilyIncome', '4850.00') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="minCgpa" class="form-label">Minimum CGPA (leave blank to switch off)</label>
                        <input type="number" step="0.01" min="0" max="4" id="minCgpa" name="minCgpa" class="form-control" value="{{ old('minCgpa', '2.50') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="zakatRule" class="form-label">Zakat Rule</label>
                        <select id="zakatRule" name="zakatRule" class="form-select" required>
                            @foreach(['any' => 'Any', 'required' => 'Required', 'excluded' => 'Excluded'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('zakatRule', 'any') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="scholarshipRule" class="form-label">Scholarship Rule</label>
                        <select id="scholarshipRule" name="scholarshipRule" class="form-select" required>
                            @foreach(['any' => 'Any', 'required' => 'Required', 'excluded' => 'Excluded'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('scholarshipRule', 'any') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="ptptnRule" class="form-label">PTPTN Rule</label>
                        <select id="ptptnRule" name="ptptnRule" class="form-select" required>
                            @foreach(['any' => 'Any', 'required' => 'Required', 'excluded' => 'Excluded'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('ptptnRule', 'any') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="isActive" name="isActive" checked>
                            <label class="form-check-label" for="isActive">Set as active criteria immediately</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Save Criteria</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header fw-semibold">Criteria History</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Semester</th>
                    <th>Max Income</th>
                    <th>Min CGPA</th>
                    <th>Zakat</th>
                    <th>Scholarship</th>
                    <th>PTPTN</th>
                    <th>Created By</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
                </thead>
                <tbody>
                @forelse($criteriaList as $item)
                    <tr>
                        <td>{{ $item->criteriaId }}</td>
                        <td>{{ $item->semester }}</td>
                        <td>{{ $item->maxFamilyIncome !== null ? 'RM ' . number_format((float)$item->maxFamilyIncome, 2) : 'Off' }}</td>
                        <td>{{ $item->minCgpa !== null ? number_format((float)$item->minCgpa, 2) : 'Off' }}</td>
                        <td>{{ ucfirst($item->zakatRule) }}</td>
                        <td>{{ ucfirst($item->scholarshipRule) }}</td>
                        <td>{{ ucfirst($item->ptptnRule) }}</td>
                        <td>{{ $item->creator->userName ?? 'N/A' }}</td>
                        <td>
                            @if($item->isActive)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            @if(!$item->isActive)
                                <form method="POST" action="{{ route('module2.criteria.activate', $item->criteriaId) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Activate</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center text-muted">No criteria records found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
