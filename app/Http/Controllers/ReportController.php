<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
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
}