@extends('EligibilityApproval.layout')

@section('title', 'Eligibility Approval | TrustAid Module 2')
@section('role', 'admin')
@section('header', 'Eligibility Review & Approval')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <ul class="nav nav-pills">
            @foreach([
                'pending' => 'Pending',
                'approved' => 'Approved',
                'rejected' => 'Rejected',
                'failed_emails' => 'Failed Emails',
                'all' => 'All',
            ] as $key => $label)
                <li class="nav-item">
                    <a class="nav-link {{ $selectedStatus === $key ? 'active' : '' }}"
                       href="{{ route('module2.approval.index', array_filter(['semester' => $selectedSemester, 'status' => $key, 'search' => $search])) }}">
                        {{ $label }} <span class="badge bg-light text-dark ms-1">{{ $statusCounts[$key] }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <form method="POST" action="{{ route('module2.approval.notify') }}"
              onsubmit="return confirm('Send login credentials to {{ $pendingNotifyCount }} approved student(s)?');">
            @csrf
            @if($selectedSemester)
                <input type="hidden" name="semester" value="{{ $selectedSemester }}">
            @endif
            <button type="submit" class="btn btn-role">
                Confirm &amp; Notify Approved ({{ $pendingNotifyCount }})
            </button>
        </form>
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

    <form method="GET" action="{{ route('module2.approval.index') }}" class="row g-2 mb-3 align-items-center">
        <input type="hidden" name="status" value="{{ $selectedStatus }}">
        <div class="col-md-3">
            <select name="semester" class="form-select">
                <option value="">All Semesters</option>
                @foreach($semesters as $sem)
                    <option value="{{ $sem }}" @selected($selectedSemester === $sem)>{{ $sem }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <input type="text" name="search" class="form-control" placeholder="Search by name or matric no..." value="{{ $search }}">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-outline-secondary">Filter</button>
            @if($search !== '')
                <a href="{{ route('module2.approval.index', ['semester' => $selectedSemester, 'status' => $selectedStatus]) }}" class="btn btn-outline-danger">Clear</a>
            @endif
        </div>
    </form>

    <form id="bulkApproveForm" method="POST" action="{{ route('module2.approval.bulk-approve') }}" class="mb-2">
        @csrf
        @if($selectedSemester)
            <input type="hidden" name="semester" value="{{ $selectedSemester }}">
        @endif
        <button type="submit" class="btn btn-sm btn-success">Approve Selected Eligible</button>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                <tr>
                    <th style="width: 36px;">
                        <input type="checkbox" class="form-check-input" id="selectAllEligible" title="Select all eligible pending">
                    </th>
                    <th>Student</th>
                    <th>Semester</th>
                    <th>Screening Result</th>
                    <th>Approval Status</th>
                    <th>Notification</th>
                    <th>Justification</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse($eligibilities as $row)
                    <tr>
                        <td>
                            @if($row->screeningResult === 'eligible' && $row->eligibilityStatus === 'pending')
                                <input type="checkbox" class="form-check-input eligible-checkbox"
                                       form="bulkApproveForm" name="eligibility_ids[]" value="{{ $row->eligibilityId }}">
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $row->user->fullName ?? $row->user->userName ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $row->user->matricNo ?? '' }}</small>
                        </td>
                        <td>{{ $row->semester ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $row->screeningResult === 'eligible' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($row->screeningResult ?? 'N/A') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $row->eligibilityStatus === 'approved' ? 'bg-success' : ($row->eligibilityStatus === 'rejected' ? 'bg-danger' : 'bg-warning text-dark') }}">
                                {{ ucfirst($row->eligibilityStatus) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $row->notificationStatus === 'sent' ? 'bg-success' : ($row->notificationStatus === 'failed' ? 'bg-danger' : 'bg-secondary') }}">
                                {{ ucfirst(str_replace('_', ' ', $row->notificationStatus)) }}
                            </span>
                        </td>
                        <td>{{ $row->justification ?? '-' }}</td>
                        <td class="d-flex flex-wrap gap-1">
                            <a href="{{ route('module2.approval.student', $row->eligibilityId) }}" class="btn btn-sm btn-outline-info">Details</a>
                            @if($row->screeningResult === 'eligible' && $row->eligibilityStatus === 'pending')
                                <form method="POST" action="{{ route('module2.approval.decide', $row->eligibilityId) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="decision" value="approved">
                                    <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                </form>
                            @elseif($row->screeningResult === 'ineligible' && $row->eligibilityStatus === 'pending')
                                <button type="button" class="btn btn-sm btn-outline-success"
                                        data-bs-toggle="modal" data-bs-target="#decisionModal"
                                        data-url="{{ route('module2.approval.decide', $row->eligibilityId) }}"
                                        data-student="{{ $row->user->fullName ?? $row->user->userName }}"
                                        data-decision="approved"
                                        data-title="Override &amp; Approve">
                                    Override
                                </button>
                            @endif
                            @if($row->eligibilityStatus === 'pending')
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                        data-bs-toggle="modal" data-bs-target="#decisionModal"
                                        data-url="{{ route('module2.approval.decide', $row->eligibilityId) }}"
                                        data-student="{{ $row->user->fullName ?? $row->user->userName }}"
                                        data-decision="rejected"
                                        data-title="Reject Student">
                                    Reject
                                </button>
                            @endif
                            @if($row->eligibilityStatus === 'approved' && $row->notificationStatus === 'failed')
                                <form method="POST" action="{{ route('module2.approval.resend', $row->eligibilityId) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-warning">Resend</button>
                                </form>
                            @endif
                            <a href="{{ route('module2.approval.justification', $row->eligibilityId) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            No records found.
                            <a href="{{ route('module2.screening.index') }}" class="ms-1">Go to Auto Screening</a>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Inline Reject / Override Justification Modal --}}
    <div class="modal fade" id="decisionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form method="POST" id="decisionModalForm" class="modal-content">
                @csrf
                <input type="hidden" name="decision" id="decisionModalDecision">
                <div class="modal-header">
                    <h5 class="modal-title" id="decisionModalTitle">Decision</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Student: <strong id="decisionModalStudent"></strong></p>
                    <label for="decisionModalJustification" class="form-label">Justification (required)</label>
                    <textarea id="decisionModalJustification" name="justification" rows="3" class="form-control" required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-role">Confirm</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('selectAllEligible')?.addEventListener('change', function (e) {
        document.querySelectorAll('.eligible-checkbox').forEach(cb => cb.checked = e.target.checked);
    });

    const decisionModal = document.getElementById('decisionModal');
    decisionModal?.addEventListener('show.bs.modal', function (event) {
        const btn = event.relatedTarget;
        document.getElementById('decisionModalForm').action = btn.getAttribute('data-url');
        document.getElementById('decisionModalDecision').value = btn.getAttribute('data-decision');
        document.getElementById('decisionModalTitle').textContent = btn.getAttribute('data-title');
        document.getElementById('decisionModalStudent').textContent = btn.getAttribute('data-student');
        document.getElementById('decisionModalJustification').value = '';
    });
</script>
@endpush
