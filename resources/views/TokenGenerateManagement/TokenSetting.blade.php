@extends('layouts.sidenav')

@section('role', 'admin')
@section('title', 'Admin Token Management | TrustAid')
@section('header', 'Token Management')

@section('content')
@php
    $activeTokens = $tokens->filter(function ($token) {
        return $token->tokenStatus === 'Active'
            && (float) $token->tokenBalance > 0
            && !\Illuminate\Support\Carbon::parse($token->expiryDate)->isPast();
    })->count();
    $pendingVerificationCount = $tokens->where('approvalStatus', 'pending')->count();
@endphp

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center justify-content-between gap-3">
            <div>
                <small class="text-muted d-block">Total Token Records</small>
                <h3 class="fw-bold mb-0">{{ number_format($tokens->count()) }}</h3>
            </div>
            <div class="stat-icon-box"><i class="bi bi-ticket-perforated-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center justify-content-between gap-3">
            <div>
                <small class="text-muted d-block">Active Tokens</small>
                <h3 class="fw-bold mb-0 text-success">{{ number_format($activeTokens) }}</h3>
            </div>
            <div class="stat-icon-box"><i class="bi bi-check-circle-fill"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center justify-content-between gap-3">
            <div>
                <small class="text-muted d-block">Total Allocated Value</small>
                <h3 class="fw-bold mb-0" style="color: var(--accent-color);">RM {{ number_format($tokens->sum('tokenValue'), 2) }}</h3>
            </div>
            <div class="stat-icon-box"><i class="bi bi-wallet2"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="trust-card trust-card-accent p-3 d-flex align-items-center justify-content-between gap-3">
            <div>
                <small class="text-muted d-block">Pending Verification</small>
                <h3 class="fw-bold mb-0 text-warning">{{ number_format($pendingVerificationCount) }}</h3>
            </div>
            <div class="stat-icon-box"><i class="bi bi-hourglass-split"></i></div>
        </div>
    </div>
</div>

<section class="trust-card trust-card-accent token-admin-records">
    <div class="trust-card-header token-admin-header">
        <div>
            <h4 class="mb-0 fw-bold" style="color: var(--accent-color);">
                <i class="bi bi-ticket-perforated-fill me-2"></i>Student Token Records
            </h4>
            <small class="text-muted">Monitoring view. Token creation and editing are managed by TD HEPA.</small>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="badge rounded-pill bg-light text-dark px-3 py-2">{{ $tokens->count() }} Records</span>
            <button type="button" class="btn btn-role" data-bs-toggle="modal" data-bs-target="#tokenSettingsModal">
                <i class="bi bi-gear-fill me-1"></i> Settings
            </button>
        </div>
    </div>

    <div class="p-3 p-md-4">
        <form method="POST" action="{{ route('module3.token.verify-notify') }}" id="verifyNotifyForm">
            @csrf

        <div class="row g-2 mb-3">
            <div class="col-md-7 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" id="adminTokenSearch" class="form-control" placeholder="Search student name or ID..." aria-label="Search student token records">
                </div>
            </div>
            <div class="col-md-4 col-lg-3">
                <select id="adminTokenStatus" class="form-select" aria-label="Filter by token status">
                    <option value="">All statuses</option>
                    <option value="pending">Pending verification</option>
                    <option value="failed">Notification failed</option>
                    <option value="active">Active</option>
                    <option value="used">Used</option>
                    <option value="expired">Expired</option>
                </select>
            </div>
            <div class="col-md-auto ms-md-auto">
                <button type="submit" class="btn btn-role w-100">
                    <i class="bi bi-check2-circle me-1"></i> Verify &amp; Notify Selected
                </button>
            </div>
        </div>
        @error('tokenIds')
            <div class="alert alert-danger py-2">{{ $message }}</div>
        @enderror

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="adminTokenTable">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Student ID</th>
                        <th>Student Name</th>
                        <th>Semester</th>
                        <th>Token ID</th>
                        <th>Allocation</th>
                        <th>Token Value</th>
                        <th>Balance</th>
                        <th>Expiry Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tokens as $token)
                        @php
                            $canVerify = $token->approvalStatus === 'pending';
                            $canRetryNotification = $token->approvalStatus === 'approved'
                                && in_array($token->notificationStatus, ['not_sent', 'failed'], true);
                            $status = $token->tokenStatus;
                            if ($status === 'Active' && \Illuminate\Support\Carbon::parse($token->expiryDate)->isPast()) {
                                $status = 'Expired';
                            } elseif ($status === 'Active' && (float) $token->tokenBalance <= 0) {
                                $status = 'Used';
                            }
                            $statusFilter = $canVerify ? 'pending' : ($canRetryNotification ? 'failed' : strtolower($status));
                            $semester = $token->academicSession ?: $token->user?->eligibilities?->first()?->semester;
                        @endphp
                        <tr data-admin-token-row data-status="{{ $statusFilter }}">
                            <td>
                                @if($canVerify || $canRetryNotification)
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="tokenIds[]"
                                        value="{{ $token->tokenId }}"
                                        aria-label="Select token #{{ $token->tokenId }} for verification or notification"
                                    >
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $token->user?->matricNo ?: ($token->user?->userName ?? '-') }}</td>
                            <td>{{ $token->user?->fullName ?: ($token->user?->userName ?? 'Unknown student') }}</td>
                            <td>{{ $semester ?: '—' }}</td>
                            <td>#{{ $token->tokenId }}</td>
                            <td>{{ $token->allocatedItem }}</td>
                            <td>RM {{ number_format((float) $token->tokenValue, 2) }}</td>
                            <td class="fw-semibold">RM {{ number_format((float) $token->tokenBalance, 2) }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($token->expiryDate)->format('d/m/Y') }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $canVerify ? 'bg-warning text-dark' : ($canRetryNotification ? 'bg-danger' : ($status === 'Active' ? 'bg-success' : ($status === 'Used' ? 'bg-secondary' : 'bg-danger'))) }} px-3">
                                    {{ $canVerify ? 'Pending Verification' : ($canRetryNotification ? 'Notification Failed' : $status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">No token records found.</td>
                        </tr>
                    @endforelse
                    @if($tokens->isNotEmpty())
                        <tr id="adminTokenNoResults" hidden>
                            <td colspan="10" class="text-center text-muted py-4">No matching token records.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
        </form>
    </div>
</section>

<div class="modal fade" id="tokenSettingsModal" tabindex="-1" aria-labelledby="tokenSettingsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content token-settings-modal">
            <form method="POST" action="{{ route('module3.token.settings.update') }}">
                @csrf
                @method('PATCH')

                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold" id="tokenSettingsModalLabel">TD HEPA Token Settings</h5>
                        <small class="text-muted">These values prefill TD HEPA's token form. TD HEPA may change them per allocation.</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="defaultTokenValue" class="form-label fw-semibold">Default Token Value Per Student (RM)</label>
                        <input
                            type="number"
                            id="defaultTokenValue"
                            name="defaultTokenValue"
                            class="form-control"
                            value="{{ old('defaultTokenValue', $tokenSettings?->defaultTokenValue) }}"
                            min="0.01"
                            step="0.01"
                            required
                        >
                        @error('defaultTokenValue')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="settingsAcademicSession" class="form-label fw-semibold">Academic Session</label>
                        <input
                            type="text"
                            id="settingsAcademicSession"
                            name="academicSession"
                            class="form-control"
                            value="{{ old('academicSession', $tokenSettings?->academicSession) }}"
                            maxlength="50"
                            placeholder="e.g. 2026/2027-1"
                            required
                        >
                        <small class="text-muted">Use the same session format as the approved student records.</small>
                        @error('academicSession')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="defaultExpiryDate" class="form-label fw-semibold">Default Expiry Date</label>
                        <input
                            type="date"
                            id="defaultExpiryDate"
                            name="defaultExpiryDate"
                            class="form-control"
                            value="{{ old('defaultExpiryDate', $tokenSettings?->defaultExpiryDate?->format('Y-m-d')) }}"
                            min="{{ now()->toDateString() }}"
                            required
                        >
                        @error('defaultExpiryDate')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-role">
                        <i class="bi bi-save me-1"></i> Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@if($errors->has('defaultTokenValue') || $errors->has('academicSession') || $errors->has('defaultExpiryDate'))
<script>
    document.addEventListener('DOMContentLoaded', function () {
        new bootstrap.Modal(document.getElementById('tokenSettingsModal')).show();
    });
</script>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const search = document.getElementById('adminTokenSearch');
        const status = document.getElementById('adminTokenStatus');
        const rows = document.querySelectorAll('[data-admin-token-row]');
        const noResults = document.getElementById('adminTokenNoResults');

        function filterTokens() {
            const query = search.value.trim().toLowerCase();
            let visibleCount = 0;

            rows.forEach(function (row) {
                const matchesSearch = row.textContent.toLowerCase().includes(query);
                const matchesStatus = !status.value || row.dataset.status === status.value;
                row.hidden = !matchesSearch || !matchesStatus;
                if (!row.hidden) visibleCount++;
            });

            if (noResults) noResults.hidden = visibleCount > 0;
        }

        search.addEventListener('input', filterTokens);
        status.addEventListener('change', filterTokens);
    });
</script>

<style>
    .token-admin-records {
        border-radius: 0.9rem;
        overflow: hidden;
    }

    .token-admin-header {
        flex-wrap: wrap;
        gap: 1rem;
    }

    .token-settings-modal {
        border: 0;
        border-radius: 0.9rem;
        overflow: hidden;
    }

    .token-settings-modal .modal-header,
    .token-settings-modal .modal-footer {
        border-color: #e9edf4;
        padding: 1rem 1.25rem;
    }

    .token-settings-modal .modal-body {
        padding: 1.25rem;
    }

    #adminTokenTable {
        min-width: 1120px;
    }

    #adminTokenTable thead th {
        background: var(--accent-soft);
        color: var(--accent-color);
        text-transform: none;
        letter-spacing: 0;
        white-space: nowrap;
    }
</style>
@endsection
