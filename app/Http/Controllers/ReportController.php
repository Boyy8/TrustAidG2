<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Eligibility;
use App\Models\SelectionCriteria;
use App\Models\Token;
use App\Models\Product;
use App\Models\TransactionLog;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    private function buildRedemptionReportData(Request $request)
    {
        // 1. Redemption Transaction Report (Filterable by Product Category & Date)
        $txQuery = TransactionLog::with(['user', 'product', 'token'])->orderBy('timeRedeem', 'desc');

        if ($request->filled('productId')) {
            $txQuery->where('productId', $request->productId);
        }
        if ($request->filled('date')) {
            $txQuery->whereDate('timeRedeem', $request->date);
        }

        $transactionReports = $txQuery->get();
        $products = Product::all();

        // 2. Student Token Usage Report (Allocated, Claimed, Balance per student)
        $studentUsageReports = Token::with('user')->get()->map(function ($token) {
            return [
                'tokenId' => $token->tokenId,
                'studentName' => $token->user->userName ?? 'Unknown',
                'allocated' => $token->tokenValue,
                'claimed' => $token->tokenValue - $token->tokenBalance,
                'balance' => $token->tokenBalance,
            ];
        });

        // 3. Claim Summary Report (By Semester & Grand Total)
        $sem1Total = TransactionLog::whereMonth('timeRedeem', '>=', 9)->whereMonth('timeRedeem', '<=', 12)->sum('amountRedeem');
        $sem2Total = TransactionLog::whereMonth('timeRedeem', '>=', 2)->whereMonth('timeRedeem', '<=', 6)->sum('amountRedeem');
        $sem3Total = TransactionLog::whereIn(DB::raw('MONTH(timeRedeem)'), [1, 7, 8])->sum('amountRedeem');
        $grandTotalClaimed = TransactionLog::sum('amountRedeem');

        // 4. Student Claim Status Report
        $claimedCount = Token::where('tokenBalance', '<=', 0)->count();
        $partialClaimCount = Token::where('tokenBalance', '>', 0)
            ->whereColumn('tokenBalance', '<', 'tokenValue')
            ->count();
        $notYetClaimedCount = Token::whereColumn('tokenBalance', 'tokenValue')->count();

        // 5. Item Redemption Report (Most redeemed items at PETAKOM Mart)
        $itemReports = Product::withCount('transactionLogs')
            ->withSum('transactionLogs', 'amountRedeem')
            ->get();

        // 6. Token Balance & Expiry Report
        $activeValidCount = Token::where('tokenStatus', 'Active')
            ->where('expiryDate', '>', Carbon::now()->addDays(7))
            ->count();
        $expiringSoonCount = Token::where('tokenStatus', 'Active')
            ->whereBetween('expiryDate', [Carbon::now(), Carbon::now()->addDays(7)])
            ->count();
        $expiredCount = Token::where('tokenStatus', 'Expired')
            ->orWhere('expiryDate', '<', Carbon::now())
            ->count();

        // 7. Percent Spending Wheel Chart Data (Overall Budget & Active Student)
        $totalAllocatedPool = Token::sum('tokenValue');
        $totalRemainingPool = Token::sum('tokenBalance');
        $budgetSpentPercent = $totalAllocatedPool > 0
            ? round(($grandTotalClaimed / $totalAllocatedPool) * 100, 1)
            : 0;

        $activeStudentId = Auth::id() ?? $request->input('userId', 1);
        $activeStudent = User::find($activeStudentId) ?? User::first();
        $studentCategoryBreakdown = $activeStudent
            ? Product::withSum(['transactionLogs' => function ($q) use ($activeStudent) {
                $q->where('userId', $activeStudent->userId);
            }], 'amountRedeem')->get()
            : collect();

        return compact(
            'transactionReports',
            'products',
            'studentUsageReports',
            'sem1Total',
            'sem2Total',
            'sem3Total',
            'grandTotalClaimed',
            'claimedCount',
            'partialClaimCount',
            'notYetClaimedCount',
            'itemReports',
            'activeValidCount',
            'expiringSoonCount',
            'expiredCount',
            'totalAllocatedPool',
            'totalRemainingPool',
            'budgetSpentPercent',
            'activeStudent',
            'studentCategoryBreakdown'
        );
    }

    public function redemptionReport(Request $request)
    {
        return view('ReportView.RedemptionReportView', $this->buildRedemptionReportData($request));
    }

    public function redemptionExport(Request $request)
    {
        $data = $this->buildRedemptionReportData($request);

        if ($request->query('download') === 'csv') {
            $filename = 'TrustAid_Redemption_Report_' . date('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"$filename\"",
            ];

            $callback = function () use ($data) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['No.', 'Transaction ID', 'Token ID', 'Student Name', 'Item Category', 'Token Used (RM)', 'Date & Time']);

                foreach ($data['transactionReports'] as $index => $tx) {
                    fputcsv($file, [
                        $index + 1,
                        $tx->transactionId,
                        $tx->tokenId,
                        $tx->user->userName ?? 'N/A',
                        $tx->product->productName ?? 'N/A',
                        number_format($tx->amountRedeem, 2),
                        $tx->timeRedeem,
                    ]);
                }
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);
        }

        return view('ReportView.RedemptionExportView', $data);
    }

    public function module2Reports(Request $request)
    {
        $semesters = Eligibility::whereNotNull('semester')
            ->distinct()
            ->orderByDesc('semester')
            ->pluck('semester');

        $selectedSemester = $request->input('semester');

        $baseQuery = Eligibility::with(['user', 'criteria']);
        if ($selectedSemester) {
            $baseQuery->where('semester', $selectedSemester);
        }
        $records = $baseQuery->get();

        // 1. M2-07: Eligibility Screening Report
        $screeningTotal = $records->count();
        $eligibleCount = $records->where('screeningResult', 'eligible')->count();
        $ineligibleCount = $records->where('screeningResult', 'ineligible')->count();
        $eligiblePercent = $screeningTotal > 0 ? round(($eligibleCount / $screeningTotal) * 100, 1) : 0.0;
        $ineligiblePercent = $screeningTotal > 0 ? round(($ineligibleCount / $screeningTotal) * 100, 1) : 0.0;

        // 2. M2-08: Approval Report (with student lists)
        $approvedStudents = $records->where('eligibilityStatus', 'approved')->values();
        $rejectedStudents = $records->where('eligibilityStatus', 'rejected')->values();
        $pendingStudents = $records->where('eligibilityStatus', 'pending')->values();

        // 3. M2-09: Approved List by Semester Report
        $approvedBySemesterQuery = Eligibility::where('eligibilityStatus', 'approved');
        if ($selectedSemester) {
            $approvedBySemesterQuery->where('semester', $selectedSemester);
        }
        $approvedBySemester = $approvedBySemesterQuery
            ->selectRaw("COALESCE(semester, 'Unspecified') as semesterLabel, COUNT(*) as totalApproved")
            ->groupBy('semesterLabel')
            ->orderByDesc('semesterLabel')
            ->get();
        $grandTotalApproved = $approvedBySemester->sum('totalApproved');

        // 4. M2-10: Criteria Utilisation Report
        $criteriaQuery = SelectionCriteria::query()->orderByDesc('criteriaId');
        if ($selectedSemester) {
            $criteriaQuery->where('semester', $selectedSemester);
        }
        $criteriaUtilisation = $criteriaQuery->withCount([
            'eligibilities as approvedCount' => fn ($q) => $q->where('eligibilityStatus', 'approved'),
        ])->get();

        // 5. M2-11: Notification Report (among approved students)
        $approvedTotal = $approvedStudents->count();
        $sentCount = $approvedStudents->where('notificationStatus', 'sent')->count();
        $failedCount = $approvedStudents->where('notificationStatus', 'failed')->count();
        $notSentCount = $approvedStudents->where('notificationStatus', 'not_sent')->count();
        $deliveryPercent = $approvedTotal > 0 ? round(($sentCount / $approvedTotal) * 100, 1) : 0.0;

        // 6. M2-12: Student Profile Update Report (among approved students)
        $profileCompletedCount = $approvedStudents->filter(function ($item) {
            $u = $item->user;
            return $u && (
                $u->profileCompletedAt !== null
                || (! empty($u->userPhoneNumber) && ! empty($u->address) && ! empty($u->bankName) && ! empty($u->bankAccountNumber))
            );
        })->count();
        $profileIncompleteCount = $approvedTotal - $profileCompletedCount;
        $profileCompletedPercent = $approvedTotal > 0 ? round(($profileCompletedCount / $approvedTotal) * 100, 1) : 0.0;
        $profileIncompletePercent = $approvedTotal > 0 ? round(($profileIncompleteCount / $approvedTotal) * 100, 1) : 0.0;

        if ($request->query('export') === 'csv') {
            $filename = 'TrustAid_Module2_Reports_' . date('Ymd_His') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ];

            return response()->stream(function () use (
                $selectedSemester,
                $screeningTotal,
                $eligibleCount,
                $ineligibleCount,
                $eligiblePercent,
                $ineligiblePercent,
                $approvedStudents,
                $rejectedStudents,
                $pendingStudents,
                $grandTotalApproved,
                $approvedTotal,
                $sentCount,
                $failedCount,
                $notSentCount,
                $deliveryPercent,
                $profileCompletedCount,
                $profileIncompleteCount,
                $profileCompletedPercent,
                $profileIncompletePercent
            ) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Report', 'Metric', 'Value']);
                fputcsv($file, ['Filter', 'Semester', $selectedSemester ?: 'All Semesters']);
                fputcsv($file, ['M2-07 Screening', 'Total Screened', $screeningTotal]);
                fputcsv($file, ['M2-07 Screening', 'Eligible', "{$eligibleCount} ({$eligiblePercent}%)"]);
                fputcsv($file, ['M2-07 Screening', 'Ineligible', "{$ineligibleCount} ({$ineligiblePercent}%)"]);
                fputcsv($file, ['M2-08 Approval', 'Approved', $approvedStudents->count()]);
                fputcsv($file, ['M2-08 Approval', 'Rejected', $rejectedStudents->count()]);
                fputcsv($file, ['M2-08 Approval', 'Pending', $pendingStudents->count()]);
                fputcsv($file, ['M2-09 Approved by Semester', 'Grand Total Approved', $grandTotalApproved]);
                fputcsv($file, ['M2-11 Notification', 'Approved Total', $approvedTotal]);
                fputcsv($file, ['M2-11 Notification', 'Sent / Failed / Not Sent', "{$sentCount} / {$failedCount} / {$notSentCount}"]);
                fputcsv($file, ['M2-11 Notification', 'Delivery Rate', "{$deliveryPercent}%"]);
                fputcsv($file, ['M2-12 Profile Update', 'Completed', "{$profileCompletedCount} ({$profileCompletedPercent}%)"]);
                fputcsv($file, ['M2-12 Profile Update', 'Incomplete', "{$profileIncompleteCount} ({$profileIncompletePercent}%)"]);
                fclose($file);
            }, 200, $headers);
        }

        return view('EligibilityApproval.ReportView', compact(
            'semesters',
            'selectedSemester',
            'screeningTotal',
            'eligibleCount',
            'ineligibleCount',
            'eligiblePercent',
            'ineligiblePercent',
            'approvedStudents',
            'rejectedStudents',
            'pendingStudents',
            'approvedBySemester',
            'grandTotalApproved',
            'criteriaUtilisation',
            'approvedTotal',
            'sentCount',
            'failedCount',
            'notSentCount',
            'deliveryPercent',
            'profileCompletedCount',
            'profileIncompleteCount',
            'profileCompletedPercent',
            'profileIncompletePercent'
        ));
    }
}