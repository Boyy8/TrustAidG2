<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module 2 Reports | TrustAid</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark" style="background-color: #0A1156;">
    <div class="container">
        <span class="navbar-brand fw-bold">TrustAid | Module 2 Reports</span>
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
    <h1 class="h3 mb-4">Module 2: Eligibility &amp; Approval Reports</h1>

    <form method="GET" action="{{ route('module2.reports.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <select name="semester" class="form-select">
                <option value="">All Semesters</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" @selected($selectedSemester === $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Filter by Semester</button>
        </div>
    </form>

    {{-- 1. M2-07 Eligibility Screening Report --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">1. Eligibility Screening Report (M2-07)</div>
        <div class="card-body row align-items-center">
            <div class="col-md-7">
                <p><strong>Total Screened:</strong> {{ $screeningTotal }}</p>
                <p class="text-success"><strong>Eligible:</strong> {{ $eligibleCount }} ({{ $eligiblePercent }}%)</p>
                <p class="text-danger mb-0"><strong>Ineligible:</strong> {{ $ineligibleCount }} ({{ $ineligiblePercent }}%)</p>
            </div>
            <div class="col-md-5" style="max-height: 220px;">
                <canvas id="screeningDonutChart"></canvas>
            </div>
        </div>
    </div>

    {{-- 2. M2-08 Approval Report --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">2. Approval Report (M2-08)</div>
        <div class="card-body">
            <div class="row g-3 mb-3">
                <div class="col-md-4"><strong>Approved:</strong> {{ $approvedStudents->count() }}</div>
                <div class="col-md-4"><strong>Rejected:</strong> {{ $rejectedStudents->count() }}</div>
                <div class="col-md-4"><strong>Pending:</strong> {{ $pendingStudents->count() }}</div>
            </div>
            <div class="row g-3">
                <div class="col-md-4">
                    <h6 class="text-success">Approved Students</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($approvedStudents as $item)
                            <li class="list-group-item px-0">{{ $item->user->fullName ?? $item->user->userName ?? 'N/A' }}</li>
                        @empty
                            <li class="list-group-item px-0 text-muted">None</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-danger">Rejected Students</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($rejectedStudents as $item)
                            <li class="list-group-item px-0">{{ $item->user->fullName ?? $item->user->userName ?? 'N/A' }}</li>
                        @empty
                            <li class="list-group-item px-0 text-muted">None</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6 class="text-warning">Pending Students</h6>
                    <ul class="list-group list-group-flush">
                        @forelse($pendingStudents as $item)
                            <li class="list-group-item px-0">{{ $item->user->fullName ?? $item->user->userName ?? 'N/A' }}</li>
                        @empty
                            <li class="list-group-item px-0 text-muted">None</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- 3. M2-09 Approved List by Semester Report --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">3. Approved List by Semester Report (M2-09)</div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                <tr>
                    <th>Semester</th>
                    <th>Approved Count</th>
                </tr>
                </thead>
                <tbody>
                @forelse($approvedBySemester as $row)
                    <tr>
                        <td>{{ $row->semesterLabel }}</td>
                        <td>{{ $row->totalApproved }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center text-muted">No approved records.</td>
                    </tr>
                @endforelse
                </tbody>
                <tfoot>
                <tr class="fw-bold">
                    <td>Grand Total</td>
                    <td>{{ $grandTotalApproved }}</td>
                </tr>
                </tfoot>
            </table>
        </div>
    </div>

    {{-- 4. M2-10 Criteria Utilisation Report --}}
    <div class="card mb-4">
        <div class="card-header fw-semibold">4. Criteria Utilisation Report (M2-10)</div>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead>
                <tr>
                    <th>Criteria ID</th>
                    <th>Semester</th>
                    <th>Max Income</th>
                    <th>Min CGPA</th>
                    <th>Zakat / Scholarship / PTPTN</th>
                    <th>Approved Students</th>
                </tr>
                </thead>
                <tbody>
                @forelse($criteriaUtilisation as $c)
                    <tr>
                        <td>{{ $c->criteriaId }}</td>
                        <td>{{ $c->semester }}</td>
                        <td>{{ $c->maxFamilyIncome !== null ? 'RM ' . number_format((float)$c->maxFamilyIncome, 2) : 'Off' }}</td>
                        <td>{{ $c->minCgpa !== null ? number_format((float)$c->minCgpa, 2) : 'Off' }}</td>
                        <td>{{ ucfirst($c->zakatRule) }} / {{ ucfirst($c->scholarshipRule) }} / {{ ucfirst($c->ptptnRule) }}</td>
                        <td>{{ $c->approvedCount }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No criteria records found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- 5. M2-11 Notification Report & 6. M2-12 Student Profile Update Report --}}
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">5. Notification Report (M2-11)</div>
                <div class="card-body">
                    <p><strong>Approved Students:</strong> {{ $approvedTotal }}</p>
                    <p class="text-success"><strong>Sent:</strong> {{ $sentCount }}</p>
                    <p class="text-danger"><strong>Failed:</strong> {{ $failedCount }}</p>
                    <p class="text-muted"><strong>Not Sent:</strong> {{ $notSentCount }}</p>
                    <p class="mb-0"><strong>Delivery Rate:</strong> {{ $deliveryPercent }}%</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header fw-semibold">6. Student Profile Update Report (M2-12)</div>
                <div class="card-body">
                    <p><strong>Approved Students:</strong> {{ $approvedTotal }}</p>
                    <p class="text-success"><strong>Completed:</strong> {{ $profileCompletedCount }} ({{ $profileCompletedPercent }}%)</p>
                    <p class="text-warning mb-0"><strong>Incomplete:</strong> {{ $profileIncompleteCount }} ({{ $profileIncompletePercent }}%)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const ctx = document.getElementById('screeningDonutChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Eligible', 'Ineligible'],
                datasets: [{
                    data: [{{ $eligibleCount }}, {{ $ineligibleCount }}],
                    backgroundColor: ['#198754', '#dc3545']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
</script>
</body>
</html>
