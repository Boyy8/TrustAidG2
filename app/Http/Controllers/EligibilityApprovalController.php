<?php

namespace App\Http\Controllers;

use App\Mail\EligibilityApprovedMail;
use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EligibilityApprovalController extends Controller
{
    public function criteriaIndex()
    {
        $activeCriteria = SelectionCriteria::where('isActive', true)
            ->orderByDesc('criteriaId')
            ->first();

        $criteriaList = SelectionCriteria::with('creator')
            ->orderByDesc('criteriaId')
            ->get();

        return view('EligibilityApproval.CriteriaSettingView', compact('activeCriteria', 'criteriaList'));
    }

    public function criteriaStore(Request $request)
    {
        $validated = $request->validate([
            'semester' => ['required', 'string', 'max:50'],
            'maxFamilyIncome' => ['nullable', 'numeric', 'min:0'],
            'minCgpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'zakatRule' => ['required', 'in:any,required,excluded'],
            'scholarshipRule' => ['required', 'in:any,required,excluded'],
            'ptptnRule' => ['required', 'in:any,required,excluded'],
            'isActive' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('isActive', true);

        if ($isActive) {
            SelectionCriteria::where('isActive', true)->update(['isActive' => false]);
        }

        SelectionCriteria::create([
            'semester' => $validated['semester'],
            'maxFamilyIncome' => $validated['maxFamilyIncome'] ?? null,
            'minCgpa' => $validated['minCgpa'] ?? null,
            'zakatRule' => $validated['zakatRule'],
            'scholarshipRule' => $validated['scholarshipRule'],
            'ptptnRule' => $validated['ptptnRule'],
            'createdBy' => Auth::id(),
            'isActive' => $isActive,
        ]);

        return redirect()
            ->route('module2.criteria.index')
            ->with('success', 'Selection criteria saved successfully.');
    }

    public function criteriaActivate(int $criteriaId)
    {
        $criteria = SelectionCriteria::findOrFail($criteriaId);

        SelectionCriteria::where('isActive', true)->update(['isActive' => false]);
        $criteria->update(['isActive' => true]);

        return redirect()
            ->route('module2.criteria.index')
            ->with('success', "Criteria for {$criteria->semester} is now active.");
    }

    public function screeningIndex(Request $request)
    {
        $activeCriteria = SelectionCriteria::where('isActive', true)
            ->orderByDesc('criteriaId')
            ->first();

        $semesters = Eligibility::whereNotNull('semester')
            ->distinct()
            ->orderByDesc('semester')
            ->pluck('semester');

        $selectedSemester = $request->input('semester', $activeCriteria?->semester ?? $semesters->first());
        $selectedResult = $request->input('screeningResult', '');
        $missingOnly = $request->boolean('missing_data');

        $baseQuery = Eligibility::with(['user', 'financial', 'criteria'])
            ->orderBy('eligibilityId');

        if ($selectedSemester) {
            $baseQuery->where('semester', $selectedSemester);
        }

        $missingDataCount = (clone $baseQuery)
            ->where('screeningRemarks', 'like', '%Missing%')
            ->count();

        $query = clone $baseQuery;
        if ($missingOnly) {
            $query->where('screeningRemarks', 'like', '%Missing%');
        } elseif ($selectedResult !== '') {
            $query->where('screeningResult', $selectedResult);
        }

        $eligibilities = $query->get();

        return view('EligibilityApproval.EligibilityIdentification', compact(
            'activeCriteria',
            'semesters',
            'selectedSemester',
            'selectedResult',
            'missingOnly',
            'missingDataCount',
            'eligibilities'
        ));
    }

    public function runScreening()
    {
        $result = Eligibility::runScreeningForActiveCriteria();

        if (! $result['ok']) {
            return redirect()
                ->route('module2.screening.index')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('module2.screening.index', ['semester' => $result['semester']])
            ->with('success', $result['message']);
    }

    public function approvalIndex(Request $request)
    {
        $semesters = Eligibility::whereNotNull('semester')
            ->distinct()
            ->orderByDesc('semester')
            ->pluck('semester');

        $selectedSemester = $request->input('semester', $semesters->first());
        $selectedStatus = $request->input('status', 'pending');
        $search = trim((string) $request->input('search', ''));

        $baseQuery = Eligibility::with(['user', 'financial', 'criteria', 'verifier'])
            ->orderBy('eligibilityId');

        if ($selectedSemester) {
            $baseQuery->where('semester', $selectedSemester);
        }

        if ($search !== '') {
            $baseQuery->whereHas('user', function ($q) use ($search) {
                $q->where('fullName', 'like', "%{$search}%")
                    ->orWhere('userName', 'like', "%{$search}%")
                    ->orWhere('matricNo', 'like', "%{$search}%");
            });
        }

        $statusCounts = [
            'all' => (clone $baseQuery)->count(),
            'pending' => (clone $baseQuery)->where('eligibilityStatus', 'pending')->count(),
            'approved' => (clone $baseQuery)->where('eligibilityStatus', 'approved')->count(),
            'rejected' => (clone $baseQuery)->where('eligibilityStatus', 'rejected')->count(),
            'failed_emails' => (clone $baseQuery)
                ->where('eligibilityStatus', 'approved')
                ->where('notificationStatus', 'failed')
                ->count(),
        ];

        $pendingNotifyCount = (clone $baseQuery)
            ->where('eligibilityStatus', 'approved')
            ->where('notificationStatus', 'not_sent')
            ->count();

        $query = clone $baseQuery;
        if ($selectedStatus === 'failed_emails') {
            $query->where('eligibilityStatus', 'approved')->where('notificationStatus', 'failed');
        } elseif ($selectedStatus && $selectedStatus !== 'all') {
            $query->where('eligibilityStatus', $selectedStatus);
        }

        $eligibilities = $query->get();

        return view('EligibilityApproval.EligibilityApprovalPage', compact(
            'semesters',
            'selectedSemester',
            'selectedStatus',
            'search',
            'statusCounts',
            'pendingNotifyCount',
            'eligibilities'
        ));
    }

    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'eligibility_ids' => ['required', 'array', 'min:1'],
            'eligibility_ids.*' => ['integer'],
        ]);

        $updated = Eligibility::whereIn('eligibilityId', $validated['eligibility_ids'])
            ->where('eligibilityStatus', 'pending')
            ->where('screeningResult', 'eligible')
            ->update([
                'eligibilityStatus' => 'approved',
                'verifiedBy' => Auth::id(),
                'verificationDate' => now()->toDateString(),
            ]);

        return redirect()
            ->route('module2.approval.index', array_filter(['semester' => $request->input('semester')]))
            ->with('success', "{$updated} eligible student(s) approved.");
    }

    public function studentDetail(int $eligibilityId)
    {
        $eligibility = Eligibility::with(['user', 'financial', 'criteria', 'verifier'])
            ->findOrFail($eligibilityId);

        $checks = [];
        $criteria = $eligibility->criteria;
        $student = $eligibility->user;
        $financial = $eligibility->financial;

        if ($criteria && $student) {
            $checks[] = [
                'label' => 'Family Income',
                'rule' => $criteria->maxFamilyIncome !== null ? '<= RM ' . number_format((float) $criteria->maxFamilyIncome, 2) : 'Off',
                'actual' => $financial && $financial->familyIncome !== null ? 'RM ' . number_format((float) $financial->familyIncome, 2) : 'Missing',
                'passed' => $criteria->maxFamilyIncome === null || ($financial && $financial->familyIncome !== null && (float) $financial->familyIncome <= (float) $criteria->maxFamilyIncome),
            ];
            $checks[] = [
                'label' => 'CGPA',
                'rule' => $criteria->minCgpa !== null ? '>= ' . number_format((float) $criteria->minCgpa, 2) : 'Off',
                'actual' => $student->cgpa !== null ? number_format((float) $student->cgpa, 2) : 'Missing',
                'passed' => $criteria->minCgpa === null || ($student->cgpa !== null && (float) $student->cgpa >= (float) $criteria->minCgpa),
            ];
            foreach ([
                ['label' => 'Zakat', 'rule' => $criteria->zakatRule, 'field' => 'zakatStatus'],
                ['label' => 'Scholarship', 'rule' => $criteria->scholarshipRule, 'field' => 'scholarshipStatus'],
                ['label' => 'PTPTN', 'rule' => $criteria->ptptnRule, 'field' => 'ptptnStatus'],
            ] as $item) {
                $val = (bool) ($financial?->{$item['field']} ?? false);
                $passed = $item['rule'] === 'any'
                    || ($item['rule'] === 'required' && $val)
                    || ($item['rule'] === 'excluded' && ! $val);
                $checks[] = [
                    'label' => $item['label'],
                    'rule' => ucfirst($item['rule']),
                    'actual' => $val ? 'Yes' : 'No',
                    'passed' => $passed,
                ];
            }
        }

        return view('EligibilityApproval.StudentDetailView', compact('eligibility', 'checks'));
    }

    public function justificationForm(int $eligibilityId)
    {
        $eligibility = Eligibility::with(['user', 'financial', 'criteria', 'verifier'])
            ->findOrFail($eligibilityId);

        return view('EligibilityApproval.JustificationView', compact('eligibility'));
    }

    public function decide(Request $request, int $eligibilityId)
    {
        $eligibility = Eligibility::findOrFail($eligibilityId);

        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'justification' => ['nullable', 'string', 'max:1000'],
        ]);

        $decision = $validated['decision'];
        $justification = trim((string) ($validated['justification'] ?? ''));
        $isOverride = $decision === 'approved' && $eligibility->screeningResult === 'ineligible';

        if (($decision === 'rejected' || $isOverride) && $justification === '') {
            return back()
                ->withErrors([
                    'justification' => $decision === 'rejected'
                        ? 'Justification is required when rejecting a student.'
                        : 'Justification is required when overriding an ineligible screening result.',
                ])
                ->withInput();
        }

        $eligibility->update([
            'eligibilityStatus' => $decision,
            'verifiedBy' => Auth::id(),
            'verificationDate' => now()->toDateString(),
            'justification' => $justification !== '' ? $justification : null,
        ]);

        return redirect()
            ->route('module2.approval.index', ['semester' => $eligibility->semester])
            ->with('success', "Student eligibility marked as {$decision}.");
    }

    public function confirmAndNotify(Request $request)
    {
        $query = Eligibility::with('user')
            ->where('eligibilityStatus', 'approved')
            ->where('notificationStatus', 'not_sent');

        if ($request->filled('semester')) {
            $query->where('semester', $request->input('semester'));
        }

        $targets = $query->get();
        $sent = 0;
        $failed = 0;

        foreach ($targets as $eligibility) {
            if ($this->sendApprovalEmail($eligibility)) {
                $sent++;
            } else {
                $failed++;
            }
        }

        $message = "Notification run finished: {$sent} sent, {$failed} failed.";

        return redirect()
            ->route('module2.approval.index', array_filter(['semester' => $request->input('semester')]))
            ->with($failed > 0 ? 'error' : 'success', $message);
    }

    public function resendNotification(int $eligibilityId)
    {
        $eligibility = Eligibility::with('user')->findOrFail($eligibilityId);

        if ($eligibility->eligibilityStatus !== 'approved' || $eligibility->notificationStatus !== 'failed') {
            return redirect()
                ->route('module2.approval.index', ['semester' => $eligibility->semester])
                ->with('error', 'Resend is only allowed for approved students whose previous notification failed.');
        }

        $ok = $this->sendApprovalEmail($eligibility);

        return redirect()
            ->route('module2.approval.index', ['semester' => $eligibility->semester])
            ->with($ok ? 'success' : 'error', $ok ? 'Notification resent successfully.' : 'Resend failed.');
    }

    private function sendApprovalEmail(Eligibility $eligibility): bool
    {
        $student = $eligibility->user;
        $temporaryPassword = Str::random(12);

        $student->update([
            'userPassword' => $temporaryPassword,
            'mustChangePassword' => true,
            'isActive' => true,
        ]);

        try {
            Mail::to($student->userEmail)->send(
                new EligibilityApprovedMail($student, $temporaryPassword, $eligibility->semester)
            );

            $eligibility->update([
                'notificationStatus' => 'sent',
                'notificationDate' => now()->toDateString(),
            ]);

            return true;
        } catch (\Throwable $e) {
            $eligibility->update([
                'notificationStatus' => 'failed',
                'notificationDate' => now()->toDateString(),
            ]);

            return false;
        }
    }

    public function approvedList(Request $request)
    {
        $semesters = Eligibility::where('eligibilityStatus', 'approved')
            ->whereNotNull('semester')
            ->distinct()
            ->orderByDesc('semester')
            ->pluck('semester');

        $selectedSemester = $request->input('semester');

        $query = Eligibility::with(['user', 'financial', 'verifier'])
            ->where('eligibilityStatus', 'approved')
            ->orderByDesc('verificationDate')
            ->orderBy('eligibilityId');

        if ($selectedSemester) {
            $query->where('semester', $selectedSemester);
        }

        $approvedList = $query->get();

        if ($request->query('export') === 'csv') {
            $filename = 'TrustAid_Approved_Students_' . date('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            return response()->stream(function () use ($approvedList) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['No.', 'Student Name', 'Matric No', 'Email', 'Semester', 'Verified Date', 'Profile Completed']);
                foreach ($approvedList as $index => $row) {
                    fputcsv($file, [
                        $index + 1,
                        $row->user->fullName ?? $row->user->userName ?? 'N/A',
                        $row->user->matricNo ?? '-',
                        $row->user->userEmail ?? '-',
                        $row->semester ?? '-',
                        $row->verificationDate?->format('Y-m-d') ?? '-',
                        $row->user && $row->user->profileCompletedAt ? 'Completed' : 'Incomplete',
                    ]);
                }
                fclose($file);
            }, 200, $headers);
        }

        return view('EligibilityApproval.ApprovedListView', compact(
            'semesters',
            'selectedSemester',
            'approvedList'
        ));
    }
}
