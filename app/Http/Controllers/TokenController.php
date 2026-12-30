<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\Token;
use App\Models\Eligibility;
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

        // Hide pending tokens so students only see tokens approved by Faculty Admin.
        $tokens = Token::where('userId', $activeUserId)
            ->where('approvalStatus', 'approved')
            ->whereIn('tokenStatus', ['Active', 'Used', 'Expired'])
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
    $products = Product::all();
    // Offer semester choices based on semesters with approved student eligibility.
    $semesters = Eligibility::whereIn('eligibilityStatus', ['approved', 'Approved'])
        ->whereNotNull('semester')
        ->distinct()
        ->orderBy('semester')
        ->pluck('semester');
    $selectedSemester = $request->input('semester');

    // List only verified, notified, active student tokens that still have value and are not expired.
    $eligibleTokensQuery = Token::with([
        'user',
        'user.eligibilities' => fn ($query) => $query->orderByDesc('eligibilityId'),
    ])
        ->where('approvalStatus', 'approved')
        ->where('notificationStatus', 'sent')
        ->where('tokenStatus', 'Active')
        ->where('tokenBalance', '>', 0)
        ->where('expiryDate', '>=', now())
        ->whereHas('user.role', fn ($query) => $query->where('roleName', 'Student'));

    // New tokens use their saved session; legacy tokens fall back to the student's eligibility semester.
    if ($selectedSemester) {
        $eligibleTokensQuery->where(function ($semesterQuery) use ($selectedSemester) {
            $semesterQuery->where('academicSession', $selectedSemester)
                ->orWhere(function ($legacyQuery) use ($selectedSemester) {
                    $legacyQuery->whereNull('academicSession')
                        ->whereHas('user.eligibilities', function ($eligibilityQuery) use ($selectedSemester) {
                            $eligibilityQuery->whereIn('eligibilityStatus', ['approved', 'Approved'])
                                ->where('semester', $selectedSemester);
                        });
                });
        });
    }

    $eligibleTokens = $eligibleTokensQuery->orderByDesc('creationDate')->get();

    if ($request->filled('tokenId')) {
        $search = trim($request->tokenId);

        // Prefer an active, verified token for the student; fall back to the latest record for clear status feedback.
        $token = Token::with('user')
            ->where('approvalStatus', 'approved')
            ->where('tokenStatus', 'Active')
            ->whereHas('user', function ($q) use ($search) {
                $q->where('matricNo', $search);
            })
            ->latest('tokenId')
            ->first();

        // If no usable token exists, load the latest match so the page can explain its status.
        if (!$token) {
            $token = Token::with('user')
                ->whereHas('user', function ($q) use ($search) {
                    $q->where('matricNo', $search);
                })
                ->latest('tokenId')
                ->first();
        }

        // Numeric input may be a token ID rather than a student's matriculation number.
        if (!$token && is_numeric($search)) {
            $token = Token::with('user')->find($search);
        }

        // Give the outlet a specific reason when a matching token cannot be redeemed.
        if (!$token) {
            $validationError = 'Invalid QR code / Matric No. No matching token found.';
        } elseif ($token->approvalStatus !== 'approved') {
            $validationError = 'This token is awaiting Faculty Admin verification.';
        } elseif ($token->tokenBalance <= 0) {
            $validationError = 'This token has already been fully used.';
        } elseif (\Carbon\Carbon::parse($token->expiryDate)->isPast() || $token->tokenStatus === 'Expired') {
            $validationError = 'This token has expired.';
        } elseif ($token->tokenStatus !== 'Active') {
            $validationError = 'This token is not active.';
        } else {
            $eligibility = Eligibility::where('userId', $token->userId)->first();
        }
    }

    // Pass the available semester list and selected filter to the PETAKOM token table.
    return view('ManageTokenRedemption.PetakomRedemptionView', compact(
        'token',
        'eligibility',
        'validationError',
        'products',
        'semesters',
        'selectedSemester',
        'eligibleTokens'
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

            // Recheck verification, notification, expiry, and status while the token row is locked.
            if (
                $token->approvalStatus !== 'approved'
                || $token->notificationStatus !== 'sent'
                || Carbon::parse($token->expiryDate)->isPast()
                || $token->tokenStatus !== 'Active'
            ) {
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

        return view('ManageTokenRedemption.AdminMonitoringView', compact(
            'tokens',
            'auditLogs'
        ));
    }
}