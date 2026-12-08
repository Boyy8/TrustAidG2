<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Token;
use App\Models\Product;
use App\Models\TransactionLog;
use App\Models\User;
use Carbon\Carbon;

/**
 * Class ReportController [TA-PKG-C-01]
 * Generates the 6 analytical and audit reports for Module 4 (ReportView [TA-PKG-V-05])
 * for Faculty Administrators, TD HEPA, PETAKOM Advisor, and PETAKOM Mart.
 */
class ReportController extends Controller
{
    /**
     * Helper method to compile all 6 Module 4 report datasets cleanly.
     */
    private function getModule4ReportData()
    {
        // 1. Redemption Transaction Report
        $transactionReports = TransactionLog::with(['user', 'product', 'token'])
            ->orderBy('timeRedeem', 'desc')
            ->get();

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

        // 3. Claim Summary Report (Breakdown by Semester & Grand Total)
        $sem1Total = TransactionLog::whereMonth('timeRedeem', '>=', 9)->whereMonth('timeRedeem', '<=', 12)->sum('amountRedeem');
        $sem2Total = TransactionLog::whereMonth('timeRedeem', '>=', 2)->whereMonth('timeRedeem', '<=', 6)->sum('amountRedeem');
        $sem3Total = TransactionLog::whereIn(\DB::raw('MONTH(timeRedeem)'), [1, 7, 8])->sum('amountRedeem');
        $grandTotalClaimed = TransactionLog::sum('amountRedeem');

        // 4. Student Claim Status Report
        $claimedCount = Token::where('tokenBalance', '<=', 0)->count();
        $partialClaimCount = Token::where('tokenBalance', '>', 0)
            ->whereColumn('tokenBalance', '<', 'tokenValue')
            ->count();
        $notYetClaimedCount = Token::whereColumn('tokenBalance', 'tokenValue')->count();

        // 5. Item Redemption Report (Most redeemed categories at PETAKOM Mart)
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

        return compact(
            'transactionReports',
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
            'expiredCount'
        );
    }

    /**
     * 1. ReportDashboardView: Main overview displaying all 6 Module 4 reports.
     */
    public function dashboard()
    {
        return view('ReportView.ReportDashboardView', $this->getModule4ReportData());
    }

    /**
     * 2. TransactionReportView: Filterable detailed redemption transaction audit log.
     */
    public function transactionReport(Request $request)
    {
        $query = TransactionLog::with(['user', 'product', 'token'])->orderBy('timeRedeem', 'desc');

        if ($request->filled('productId')) {
            $query->where('productId', $request->productId);
        }
        if ($request->filled('date')) {
            $query->whereDate('timeRedeem', $request->date);
        }

        $transactions = $query->get();
        $products = Product::all();

        return view('ReportView.TransactionReportView', compact('transactions', 'products'));
    }

    /**
     * 3. VendorSalesReportView: PETAKOM Mart item redemption & financial settlement summary.
     */
    public function vendorSalesReport()
    {
        $itemSales = Product::withCount('transactionLogs')
            ->withSum('transactionLogs', 'amountRedeem')
            ->get();

        $totalSettlement = TransactionLog::sum('amountRedeem');

        return view('ReportView.VendorSalesReportView', compact('itemSales', 'totalSettlement'));
    }

    /**
     * 4. ExportReportView: Preview and download official CSV/Print reports for TD HEPA & Admin.
     */
    public function exportReport(Request $request)
    {
        $data = $this->getModule4ReportData();

        // Handle direct CSV download when ?download=csv is triggered
        if ($request->query('download') === 'csv') {
            $filename = 'TrustAid_Module4_Redemption_Report_' . date('Ymd_His') . '.csv';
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

        return view('ReportView.ExportReportView', $data);
    }
}