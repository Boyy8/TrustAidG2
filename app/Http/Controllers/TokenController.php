<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Token;
use App\Models\Product;
use App\Models\TransactionLog;
use App\Models\Report;
use App\Models\User;
use Carbon\Carbon;

/**
 * Class TokenController [TA-PKG-C-01]
 * Controls token verification, redemption processing, automatic balance deduction,
 * and role-based transaction logs for Module 4 (ManageTokenRedemption).
 */
class TokenController extends Controller
{
    /**
     * 1. StudentRedemptionView: Displays student's digital token ID, usage conditions,
     * available balance, and redemption notification history.
     */
    public function studentView($userId = 1)
    {
        $activeUserId = Auth::id() ?? $userId;
        $student = User::findOrFail($activeUserId);

        $tokens = Token::where('userId', $activeUserId)
            ->orderBy('creationDate', 'desc')
            ->get();

        $transactions = TransactionLog::with(['product', 'token'])
            ->where('userId', $activeUserId)
            ->orderBy('timeRedeem', 'desc')
            ->get();

        $notifications = Report::where('userId', $activeUserId)
            ->orderBy('reportId', 'desc')
            ->get();

        return view('ManageTokenRedemption.StudentRedemptionView', compact(
            'student',
            'tokens',
            'transactions',
            'notifications'
        ));
    }

    /**
     * 2. PetakomRedemptionView: Real-time token lookup & eligibility verification
     * at PETAKOM Mart before processing redemption.
     */
    public function petakomRedemptionView(Request $request)
    {
        $token = null;
        $eligibility = null;
        $validationError = null;

        if ($request->filled('tokenId')) {
            $token = Token::with('user')->where('tokenId', $request->tokenId)->first();

            if (!$token) {
                $validationError = "Token ID #{$request->tokenId} does not exist in TrustAid.";
            } else {
                $eligibility = $token->user->eligibilities()
                    ->latest('verificationDate')
                    ->first();

                if (!$eligibility || $eligibility->eligibilityStatus !== 'Approved') {
                    $validationError = "Verification Failed: Student eligibility is not approved.";
                } elseif (Carbon::parse($token->expiryDate)->isPast() || $token->tokenStatus === 'Expired') {
                    if ($token->tokenStatus !== 'Expired') {
                        $token->update(['tokenStatus' => 'Expired']);
                    }
                    $validationError = "Verification Failed: Token #{$token->tokenId} has expired.";
                } elseif ($token->tokenStatus === 'Used' || $token->tokenBalance <= 0) {
                    $validationError = "Verification Failed: Token #{$token->tokenId} has already been fully used.";
                }
            }
        }

        $products = Product::all();

        return view('ManageTokenRedemption.PetakomRedemptionView', compact(
            'token',
            'eligibility',
            'products',
            'validationError'
        ));
    }

    /**
     * 3. Process Redemption: Validates balance, deducts amount atomically,
     * marks token as 'Used' when balance reaches RM0, logs transaction, and notifies student.
     */
    public function processRedemption(Request $request)
    {
        $request->validate([
            'tokenId' => 'required|exists:tokens,tokenId',
            'productId' => 'required|exists:products,productId',
            'amountRedeem' => 'required|numeric|min:0.01',
        ]);

        return DB::transaction(function () use ($request) {
            $token = Token::with('user')->lockForUpdate()->findOrFail($request->tokenId);

            // Real-time re-validation to prevent double spending or expired usage
            if (Carbon::parse($token->expiryDate)->isPast() || $token->tokenStatus !== 'Active') {
                return back()->with('error', 'Transaction rejected: Token is no longer active.');
            }

            if ($request->amountRedeem > $token->tokenBalance) {
                return back()->with('error', 'Transaction rejected: Amount exceeds available token balance (RM ' . number_format($token->tokenBalance, 2) . ').');
            }

            // Deduct balance & update tokenStatus to 'Used' if depleted
            $token->tokenBalance -= $request->amountRedeem;
            if ($token->tokenBalance <= 0) {
                $token->tokenBalance = 0;
                $token->tokenStatus = 'Used';
            }
            $token->save();

            // Record TransactionLog (SDD Section 2.2.3)
            $transaction = TransactionLog::create([
                'tokenId' => $token->tokenId,
                'userId' => $token->userId,
                'productId' => $request->productId,
                'amountRedeem' => $request->amountRedeem,
                'timeRedeem' => Carbon::now(),
            ]);

            // Record Student Notification & Audit Trail in Report (SDD Section 2.2.4)
            $product = Product::findOrFail($request->productId);
            $staffName = Auth::user()->userName ?? 'PETAKOM Mart Staff (ID: 3)';
            $receiptMessage = "Redeemed {$product->productName} (RM " . number_format($request->amountRedeem, 2) .
                              ") at PETAKOM Mart via {$staffName}. Remaining Balance: RM " . number_format($token->tokenBalance, 2);

            Report::create([
                'transactionId' => $transaction->transactionId,
                'userId' => $token->userId,
                'reportInfo' => $receiptMessage,
            ]);

            return redirect()->route('petakom.redemption')
                ->with('success', "Redemption Complete for {$token->user->userName}! {$receiptMessage}");
        });
    }

    /**
     * 4. PetakomTransactionView: Outlet transaction history for PETAKOM Mart staff.
     */
    public function petakomTransactionView()
    {
        $transactions = TransactionLog::with(['user', 'product', 'token'])
            ->orderBy('timeRedeem', 'desc')
            ->get();

        $totalRedeemed = $transactions->sum('amountRedeem');

        return view('ManageTokenRedemption.PetakomTransactionView', compact(
            'transactions',
            'totalRedeemed'
        ));
    }

    /**
     * 5. TDHEPALogsView: Token claim & usage oversight for TD HEPA & PETAKOM Advisor.
     */
    public function tdhepaLogsView()
    {
        $transactions = TransactionLog::with(['user', 'product', 'token'])
            ->orderBy('timeRedeem', 'desc')
            ->get();

        $studentUsages = Token::with('user')->get();

        return view('ManageTokenRedemption.TDHEPALogsView', compact(
            'transactions',
            'studentUsages'
        ));
    }

    /**
     * 6. AdminMonitoringView: System-wide token monitoring & audit log for Faculty Admin.
     * Note: Matches exact filename 'AdminmonitoringView.blade.php' in resources/views/ManageTokenRedemption/.
     */
    public function adminMonitoringView()
    {
        $tokens = Token::with('user')->orderBy('creationDate', 'desc')->get();
        $auditLogs = Report::with(['user', 'transactionLog'])->orderBy('reportId', 'desc')->get();

        return view('ManageTokenRedemption.AdminmonitoringView', compact(
            'tokens',
            'auditLogs'
        ));
    }
}