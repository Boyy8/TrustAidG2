@extends('EligibilityApproval.layout')

@section('title', 'Selection Criteria Setting | TrustAid Module 2')
@section('role', 'tdhepa')
@section('header', 'Selection Criteria Setting')

@section('content')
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

    <div class="card mb-4" id="criteriaFormCard">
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
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="maxFamilyIncome" class="form-label mb-0">Max Family Income (RM)</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="toggleIncome" checked>
                                <label class="form-check-label small" for="toggleIncome">Enabled</label>
                            </div>
                        </div>
                        <input type="number" step="0.01" min="0" id="maxFamilyIncome" name="maxFamilyIncome" class="form-control" value="{{ old('maxFamilyIncome', '4850.00') }}">
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="minCgpa" class="form-label mb-0">Minimum CGPA</label>
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="toggleCgpa" checked>
                                <label class="form-check-label small" for="toggleCgpa">Enabled</label>
                            </div>
                        </div>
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
                        <button type="submit" class="btn btn-role">Save Criteria</button>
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
                    <th>Actions</th>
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
                        <td class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary reuse-criteria-btn"
                                    data-semester="{{ $item->semester }}"
                                    data-income="{{ $item->maxFamilyIncome ?? '' }}"
                                    data-cgpa="{{ $item->minCgpa ?? '' }}"
                                    data-zakat="{{ $item->zakatRule }}"
                                    data-scholarship="{{ $item->scholarshipRule }}"
                                    data-ptptn="{{ $item->ptptnRule }}">
                                Reuse
                            </button>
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
@endsection

@push('scripts')
<script>
    function bindToggle(toggleId, inputId) {
        const toggle = document.getElementById(toggleId);
        const input = document.getElementById(inputId);
        if (!toggle || !input) return;

        toggle.addEventListener('change', () => {
            input.disabled = !toggle.checked;
            if (!toggle.checked) {
                input.value = '';
            }
        });
    }

    bindToggle('toggleIncome', 'maxFamilyIncome');
    bindToggle('toggleCgpa', 'minCgpa');

    document.querySelectorAll('.reuse-criteria-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('semester').value = btn.dataset.semester || '';

            const incToggle = document.getElementById('toggleIncome');
            const incInput = document.getElementById('maxFamilyIncome');
            incToggle.checked = btn.dataset.income !== '';
            incInput.disabled = !incToggle.checked;
            incInput.value = btn.dataset.income;

            const cgpaToggle = document.getElementById('toggleCgpa');
            const cgpaInput = document.getElementById('minCgpa');
            cgpaToggle.checked = btn.dataset.cgpa !== '';
            cgpaInput.disabled = !cgpaToggle.checked;
            cgpaInput.value = btn.dataset.cgpa;

            document.getElementById('zakatRule').value = btn.dataset.zakat;
            document.getElementById('scholarshipRule').value = btn.dataset.scholarship;
            document.getElementById('ptptnRule').value = btn.dataset.ptptn;

            document.getElementById('criteriaFormCard')?.scrollIntoView({ behavior: 'smooth' });
        });
    });
</script>
@endpush
