@extends('layouts.sidenav')

@section('role', 'tdhepa')
@section('title', 'TD HEPA Token Management | TrustAid')
@section('header', 'Token Management')

@section('content')
@php
    $totalStudents = $eligibleStudents->count();
    $allocatedStudentCount = $studentUsages->pluck('userId')->unique()->count();
    $generatedTokens = $studentUsages->sum('tokenValue');
    $availableTokens = $studentUsages->sum('tokenBalance');
    $pendingTokens = $studentUsages->sum(fn ($token) => max(0, $token->tokenValue - $token->tokenBalance));
@endphp

<div class="container-fluid">

    {{-- Page Description --}}
    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="fw-bold">Token Management</h4>
                <p class="text-muted mb-0">
                    Generate and manage digital tokens for eligible students.
                </p>
            </div>
            <button type="button" class="btn btn-role" data-bs-toggle="modal" data-bs-target="#generateTokenModal">
                <i class="bi bi-plus-circle me-1"></i> Generate New Token
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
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

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="token-summary-card">
                <div>
                    <div class="token-summary-label">Eligible Students</div>
                    <div class="token-summary-value value-blue">{{ number_format($totalStudents) }}</div>
                </div>
                <div class="token-summary-icon icon-blue"><i class="bi bi-people-fill"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="token-summary-card">
                <div>
                    <div class="token-summary-label">Generated Tokens</div>
                    <div class="token-summary-value value-green">{{ number_format($generatedTokens, 2) }}</div>
                </div>
                <div class="token-summary-icon icon-green"><i class="bi bi-ticket-perforated-fill"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="token-summary-card">
                <div>
                    <div class="token-summary-label">Available Tokens</div>
                    <div class="token-summary-value value-sky">{{ number_format($availableTokens, 2) }}</div>
                </div>
                <div class="token-summary-icon icon-sky"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="token-summary-card">
                <div>
                    <div class="token-summary-label">Pending Tokens</div>
                    <div class="token-summary-value value-orange">{{ number_format($pendingTokens, 2) }}</div>
                </div>
                <div class="token-summary-icon icon-orange"><i class="bi bi-clock-history"></i></div>
            </div>
        </div>
    </div>

    <section class="trust-card trust-card-accent token-records-card">
        <div class="trust-card-header token-records-header">
            <h4 class="token-records-title mb-0">
                <i class="bi bi-ticket-perforated-fill me-2"></i>Token Allocation Records
            </h4>
            <span class="student-count-pill">
                <i class="bi bi-people-fill me-1"></i>
                <span id="allocatedStudentCount">{{ number_format($allocatedStudentCount) }}</span> Students
            </span>
        </div>

        <div class="p-3 p-md-4">
            <div class="row g-2 mb-3">
                <div class="col-md-7 col-lg-6">
                    <div class="input-group token-search">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input
                            type="search"
                            id="tokenSearch"
                            class="form-control"
                            placeholder="Search by student name or ID..."
                            aria-label="Search by student name or ID"
                        >
                    </div>
                </div>
                <div class="col-auto">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary token-filter-button dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><button type="button" class="dropdown-item token-status-filter active" data-status="">All statuses</button></li>
                            <li><button type="button" class="dropdown-item token-status-filter" data-status="pending">Pending verification</button></li>
                            <li><button type="button" class="dropdown-item token-status-filter" data-status="active">Active</button></li>
                            <li><button type="button" class="dropdown-item token-status-filter" data-status="used">Used</button></li>
                            <li><button type="button" class="dropdown-item token-status-filter" data-status="expired">Expired</button></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle token-table mb-0" id="tokenTable">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Student Name</th>
                            <th>Semester</th>
                            <th>Token Value (RM)</th>
                            <th>Token Allocation</th>
                            <th>Total Value (RM)</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($studentUsages as $token)
                            @php
                                $tokenStatus = $token->tokenStatus;
                                if ($tokenStatus === 'Active' && \Illuminate\Support\Carbon::parse($token->expiryDate)->isPast()) {
                                    $tokenStatus = 'Expired';
                                } elseif ((float) $token->tokenBalance <= 0 && $tokenStatus === 'Active') {
                                    $tokenStatus = 'Used';
                                }
                                $semester = $token->academicSession ?: $token->user?->eligibilities?->first()?->semester;
                            @endphp
                            <tr
                                data-token-row
                                data-status="{{ strtolower($tokenStatus) }}"
                            >
                                <td class="fw-semibold">{{ $token->user?->matricNo ?: ($token->user?->userName ?? '-') }}</td>
                                <td>{{ $token->user?->fullName ?: ($token->user?->userName ?? 'Unknown student') }}</td>
                                <td>{{ $semester ?: '—' }}</td>
                                <td>RM {{ number_format((float) $token->tokenValue, 2) }}</td>
                                <td>1</td>
                                <td class="fw-semibold">RM {{ number_format((float) $token->tokenValue, 2) }}</td>
                                <td>
                                    <span class="token-status-badge token-status-{{ strtolower($tokenStatus) }}">
                                        <span class="status-dot"></span>{{ $tokenStatus }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($token->approvalStatus === 'pending')
                                        <button
                                            type="button"
                                            class="token-action-button edit-token-button"
                                            title="Edit pending token"
                                            aria-label="Edit token for {{ $token->user?->fullName ?: ($token->user?->userName ?? 'student') }}"
                                            data-token-id="{{ $token->tokenId }}"
                                            data-update-url="{{ route('module3.token.update', $token->tokenId) }}"
                                            data-token-value="{{ $token->tokenValue }}"
                                            data-allocated-item="{{ $token->allocatedItem }}"
                                            data-expiry-date="{{ \Illuminate\Support\Carbon::parse($token->expiryDate)->format('Y-m-d') }}"
                                        >
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">No token records found.</td>
                            </tr>
                        @endforelse
                        @if($studentUsages->isNotEmpty())
                            <tr id="tokenNoResults" hidden>
                                <td colspan="8" class="text-center text-muted py-4">No matching token records.</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pt-3">
                <small class="text-muted" id="tokenRecordSummary">Showing 0 records</small>
                <nav aria-label="Token records pagination" class="token-pagination">
                    <button type="button" class="token-page-button" id="tokenPreviousPage" aria-label="Previous page">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <span class="token-current-page" id="tokenPageNumber">1</span>
                    <button type="button" class="token-page-button" id="tokenNextPage" aria-label="Next page">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </nav>
            </div>
        </div>
    </section>

</div>

<div class="modal fade" id="generateTokenModal" tabindex="-1" aria-labelledby="generateTokenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content token-allocation-modal">
            <form method="POST" action="{{ route('module3.token.store') }}">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="generateTokenModalLabel">Create Token Allocation</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="allocationName" class="form-label fw-bold">Allocation Name</label>
                        <input
                            type="text"
                            id="allocationName"
                            name="allocationName"
                            class="form-control token-allocation-input"
                            value="{{ old('allocationName') }}"
                            maxlength="255"
                            placeholder="e.g. Student Welfare Assistance 2026"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="academicSession" class="form-label fw-bold">Academic Session</label>
                        <input
                            type="text"
                            id="academicSession"
                            name="academicSession"
                            class="form-control token-allocation-input"
                            value="{{ old('academicSession', $tokenSettings?->academicSession) }}"
                            maxlength="50"
                            placeholder="e.g. 2026/2027-1"
                            required
                        >
                        <small class="text-white-50">Prefilled from Admin settings; you can change it for this allocation.</small>
                    </div>

                    <div class="mb-3">
                        <label for="tokenValue" class="form-label fw-bold">Token Value Per Student (RM)</label>
                        <input
                            type="number"
                            id="tokenValue"
                            name="tokenValue"
                            class="form-control token-allocation-input"
                            min="0.01"
                            step="0.01"
                            value="{{ old('tokenValue', $tokenSettings?->defaultTokenValue) }}"
                            placeholder="e.g. 100.00"
                            required
                        >
                        <small class="text-white-50">Prefilled from Admin settings; you can change it for this allocation.</small>
                    </div>

                    <div class="mb-3">
                        <label for="numberOfStudents" class="form-label fw-bold">Number of Students</label>
                        <input
                            type="number"
                            id="numberOfStudents"
                            name="numberOfStudents"
                            class="form-control token-allocation-input"
                            min="1"
                            step="1"
                            value="{{ old('numberOfStudents') }}"
                            placeholder="e.g. 100"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="expiryDate" class="form-label fw-bold">Expiry Date</label>
                        <input
                            type="date"
                            id="expiryDate"
                            name="expiryDate"
                            class="form-control token-allocation-input"
                            value="{{ old('expiryDate', $tokenSettings?->defaultExpiryDate?->format('Y-m-d') ?? now()->addMonth()->toDateString()) }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                        <small class="text-white-50">Prefilled from Admin settings; you can change it for this allocation.</small>
                    </div>

                    <div class="estimated-allocation-box">
                        <div class="fw-bold mb-1">Estimated Total Allocation</div>
                        <div class="estimated-total" id="estimatedTotal">RM 0.00</div>
                        <small id="allocationCalculate">Calculate: RM0.00 x 0 students</small>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-role w-100 py-3">
                        <i class="bi bi-download me-2"></i> Save Allocation
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editTokenModal" tabindex="-1" aria-labelledby="editTokenModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content token-allocation-modal">
            <form id="editTokenForm" method="POST">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="editTokenModalLabel">Edit Student Token</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editTokenValue" class="form-label fw-bold">Token Value (RM)</label>
                        <input
                            type="number"
                            id="editTokenValue"
                            name="tokenValue"
                            class="form-control token-allocation-input"
                            min="0.01"
                            step="0.01"
                            value="{{ old('tokenValue') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="editAllocatedItem" class="form-label fw-bold">Token Allocation</label>
                        <input
                            type="text"
                            id="editAllocatedItem"
                            name="allocatedItem"
                            class="form-control token-allocation-input"
                            value="{{ old('allocatedItem') }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label for="editExpiryDate" class="form-label fw-bold">Expiry Date</label>
                        <input
                            type="date"
                            id="editExpiryDate"
                            name="expiryDate"
                            class="form-control token-allocation-input"
                            value="{{ old('expiryDate') }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                    </div>
                    <small class="text-white-50">The remaining balance is adjusted to preserve amounts already redeemed.</small>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-role">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->any() || session('error'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('editTokenId'))
            const editButton = document.querySelector('.edit-token-button[data-token-id="{{ session('editTokenId') }}"]');
            if (editButton) {
                document.getElementById('editTokenForm').action = editButton.dataset.updateUrl;
                new bootstrap.Modal(document.getElementById('editTokenModal')).show();
            }
        @else
            new bootstrap.Modal(document.getElementById('generateTokenModal')).show();
        @endif
    });
</script>
@endif

<style>
    .token-summary-card {
        min-height: 98px;
        padding: 1rem 1.2rem;
        background: #fff;
        border: 1px solid rgba(226, 232, 240, 0.8);
        border-radius: 0.9rem;
        box-shadow: 0 5px 14px rgba(15, 23, 42, 0.07);
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
    }

    .token-summary-label {
        color: #34415f;
        font-size: 0.9rem;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }

    .token-summary-value {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .value-blue, .icon-blue { color: #2474ed; }
    .value-green, .icon-green { color: #13996a; }
    .value-sky, .icon-sky { color: #1195ee; }
    .value-orange, .icon-orange { color: #f28a00; }

    .token-summary-icon {
        font-size: 2rem;
        opacity: 0.7;
    }

    .token-records-card {
        border-radius: 0.9rem;
        overflow: hidden;
    }

    .token-records-header {
        min-height: 68px;
        padding: 1rem 1.25rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .token-records-title {
        color: #111b4a;
        font-size: 1.15rem;
        font-weight: 800;
    }

    .student-count-pill {
        border-radius: 50rem;
        padding: 0.55rem 0.9rem;
        background: #d8f7e5;
        color: #14763c;
        font-size: 0.85rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .token-search .input-group-text,
    .token-search .form-control {
        min-height: 44px;
        background: #fff;
        border-color: #d8e0ee;
    }

    .token-search .input-group-text {
        color: #5d6b88;
        border-right: 0;
    }

    .token-search .form-control {
        border-left: 0;
        box-shadow: none;
    }

    .token-search .form-control:focus {
        border-color: #d8e0ee;
    }

    .token-filter-button {
        min-height: 44px;
        color: #17213e;
        border-color: #aebbd0;
        font-weight: 700;
        padding-inline: 1.15rem;
    }

    .token-table {
        min-width: 960px;
    }

    .token-table thead th {
        color: #111b4a;
        background: #eaf1fb;
        border-bottom: 0;
        text-transform: none;
        letter-spacing: 0;
        font-size: 0.83rem;
        white-space: nowrap;
    }

    .token-table tbody td {
        color: #19223c;
        border-color: #e9edf4;
        white-space: nowrap;
    }

    .token-status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.72rem;
        border-radius: 50rem;
        font-size: 0.78rem;
        font-weight: 700;
    }

    .token-status-active {
        background: #ddf8e7;
        color: #166b3b;
    }

    .token-status-used {
        background: #e8edfb;
        color: #344b9a;
    }

    .token-status-expired {
        background: #fee2e2;
        color: #a52c2c;
    }

    .status-dot {
        width: 8px;
        height: 8px;
        background: currentColor;
        border-radius: 50%;
    }

    .token-action-button,
    .token-page-button {
        width: 40px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid #d6e1f2;
        border-radius: 0.55rem;
        color: #1764df;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }

    .token-action-button:hover,
    .token-page-button:hover:not(:disabled) {
        background: #edf4ff;
        border-color: #9db9e8;
    }

    .token-pagination {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .token-page-button:disabled {
        color: #aab4c4;
        cursor: default;
    }

    .token-current-page {
        min-width: 36px;
        height: 36px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0.55rem;
        background: #f96302;
        color: #fff;
        font-weight: 700;
    }

    .token-allocation-modal {
        background: #080d35;
        color: #f8fafc;
        border: 1px solid #182052;
        border-radius: 0.35rem;
    }

    .token-allocation-modal .modal-header,
    .token-allocation-modal .modal-footer {
        border: 0;
    }

    .token-allocation-modal .modal-header {
        padding: 1.25rem 1.5rem 0.75rem;
    }

    .token-allocation-modal .modal-body {
        padding: 0.5rem 1.5rem 1.25rem;
    }

    .token-allocation-modal .modal-footer {
        padding: 0 1.5rem 1.25rem;
    }

    .token-allocation-modal .form-label {
        color: #f8fafc;
        margin-bottom: 0.45rem;
    }

    .token-allocation-input {
        background: #111b4a;
        border: 1px solid #111b4a;
        color: #f8fafc;
        min-height: 52px;
        border-radius: 0.25rem;
    }

    .token-allocation-input::placeholder {
        color: #7f879b;
    }

    .token-allocation-input:focus {
        background: #111b4a;
        border-color: #f96302;
        color: #f8fafc;
        box-shadow: 0 0 0 0.15rem rgba(249, 99, 2, 0.18);
    }

    .token-allocation-input::-webkit-calendar-picker-indicator {
        filter: invert(1);
    }

    .estimated-allocation-box {
        background: #111b4a;
        border: 1px solid #111b4a;
        border-radius: 0.25rem;
        padding: 1.1rem 1.25rem;
        margin-top: 0.5rem;
        color: #f8fafc;
    }

    .estimated-total {
        color: #31a7ed;
        font-size: 1.75rem;
        font-weight: 800;
        line-height: 1.2;
    }

    .estimated-allocation-box small {
        color: #f7b84b;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tokenValueInput = document.getElementById('tokenValue');
        const studentCountInput = document.getElementById('numberOfStudents');
        const estimatedTotal = document.getElementById('estimatedTotal');
        const allocationCalculate = document.getElementById('allocationCalculate');

        function updateEstimatedTotal() {
            const value = parseFloat(tokenValueInput.value) || 0;
            const count = parseInt(studentCountInput.value) || 0;
            const total = value * count;

            estimatedTotal.textContent = 'RM ' + total.toLocaleString('en-MY', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            allocationCalculate.textContent = `Calculate: RM${value.toLocaleString('en-MY', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            })} x ${count} students`;
        }

        tokenValueInput.addEventListener('input', updateEstimatedTotal);
        studentCountInput.addEventListener('input', updateEstimatedTotal);
        updateEstimatedTotal();

        const tokenSearch = document.getElementById('tokenSearch');
        const tokenRows = Array.from(document.querySelectorAll('[data-token-row]'));
        const tokenStatusFilters = document.querySelectorAll('.token-status-filter');
        const tokenRecordSummary = document.getElementById('tokenRecordSummary');
        const tokenPageNumber = document.getElementById('tokenPageNumber');
        const tokenPreviousPage = document.getElementById('tokenPreviousPage');
        const tokenNextPage = document.getElementById('tokenNextPage');
        const tokenNoResults = document.getElementById('tokenNoResults');
        const pageSize = 5;
        let currentPage = 1;
        let selectedStatus = '';

        function renderTokenRows() {
            const query = tokenSearch.value.trim().toLowerCase();
            const filteredRows = tokenRows.filter(function (row) {
                const matchesSearch = row.textContent.toLowerCase().includes(query);
                const matchesStatus = !selectedStatus || row.dataset.status === selectedStatus;
                return matchesSearch && matchesStatus;
            });
            const pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
            currentPage = Math.min(currentPage, pageCount);
            const firstIndex = (currentPage - 1) * pageSize;
            const visibleRows = new Set(filteredRows.slice(firstIndex, firstIndex + pageSize));

            tokenRows.forEach(function (row) {
                row.hidden = !visibleRows.has(row);
            });

            if (tokenNoResults) {
                tokenNoResults.hidden = filteredRows.length > 0;
            }

            const firstRecord = filteredRows.length ? firstIndex + 1 : 0;
            const lastRecord = Math.min(firstIndex + pageSize, filteredRows.length);
            tokenRecordSummary.textContent =
                `Showing ${firstRecord} - ${lastRecord} of ${filteredRows.length} records`;
            tokenPageNumber.textContent = currentPage;
            tokenPreviousPage.disabled = currentPage <= 1;
            tokenNextPage.disabled = currentPage >= pageCount;
        }

        tokenSearch.addEventListener('input', function () {
            currentPage = 1;
            renderTokenRows();
        });

        tokenStatusFilters.forEach(function (button) {
            button.addEventListener('click', function () {
                selectedStatus = button.dataset.status;
                tokenStatusFilters.forEach(item => item.classList.remove('active'));
                button.classList.add('active');
                currentPage = 1;
                renderTokenRows();
            });
        });

        tokenPreviousPage.addEventListener('click', function () {
            if (currentPage > 1) {
                currentPage--;
                renderTokenRows();
            }
        });

        tokenNextPage.addEventListener('click', function () {
            currentPage++;
            renderTokenRows();
        });

        document.querySelectorAll('.edit-token-button').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('editTokenForm').action = button.dataset.updateUrl;
                document.getElementById('editTokenValue').value = button.dataset.tokenValue;
                document.getElementById('editAllocatedItem').value = button.dataset.allocatedItem;
                document.getElementById('editExpiryDate').value = button.dataset.expiryDate;
                new bootstrap.Modal(document.getElementById('editTokenModal')).show();
            });
        });

        renderTokenRows();
    });
</script>
@endsection