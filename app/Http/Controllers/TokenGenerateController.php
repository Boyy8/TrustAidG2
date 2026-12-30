<?php

namespace App\Http\Controllers;

use App\Mail\TokenIssuedMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Models\Token;
use App\Models\Product;
use App\Models\TransactionLog;
use App\Models\Report;
use App\Models\User;
use App\Models\Eligibility;
use App\Models\TokenGenerationSetting;
use Carbon\Carbon;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class TokenGenerateController extends Controller
{
       /**
     * 0. TokenGenerationView: Token management summary for TD HEPA.
     */
    public function tokenGenerationView()
    {
        $studentUsages = Token::with([
            'user',
            'user.eligibilities' => fn ($query) => $query->orderByDesc('eligibilityId'),
        ])
            ->orderBy('creationDate', 'desc')
            ->get();

        $totalAllocatedTokens = (float) $studentUsages->sum('tokenValue');
        $eligibleStudents = User::whereHas('role', fn ($q) => $q->where('roleName', 'Student'))
            ->whereHas('eligibilities', fn ($q) => $q->whereIn('eligibilityStatus', ['approved', 'Approved']))
            ->orderBy('fullName')
            ->get();
        $tokenSettings = TokenGenerationSetting::first();

        return view('TokenGenerateManagement.TokenGenerate', compact(
            'studentUsages',
            'totalAllocatedTokens',
            'eligibleStudents',
            'tokenSettings'
        ));
    }

    public function storeGeneratedToken(Request $request)
    {
        $validated = $request->validate([
            'allocationName' => ['required', 'string', 'max:255'],
            'academicSession' => ['required', 'string', 'max:50'],
            'tokenValue' => ['required', 'numeric', 'min:0.01'],
            'numberOfStudents' => ['required', 'integer', 'min:1'],
            'expiryDate' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $approvedEligibilityIds = Eligibility::whereIn('eligibilityStatus', ['approved', 'Approved'])
            ->where('semester', $validated['academicSession'])
            ->orderBy('eligibilityId')
            ->pluck('userId');

        $approvedStudentIds = $approvedEligibilityIds->unique()->values();
        $numberOfStudents = (int) $validated['numberOfStudents'];

        if ($approvedStudentIds->count() < $numberOfStudents) {
            return back()
                ->withInput()
                ->with('error', "Only {$approvedStudentIds->count()} approved student(s) are available for this academic session.");
        }

        DB::transaction(function () use ($validated, $approvedStudentIds, $numberOfStudents) {
            foreach ($approvedStudentIds->take($numberOfStudents) as $studentId) {
                Token::create([
                    'userId' => $studentId,
                    'approvalStatus' => 'pending',
                    'notificationStatus' => 'not_sent',
                    'academicSession' => $validated['academicSession'],
                    'tokenValue' => $validated['tokenValue'],
                    'tokenBalance' => $validated['tokenValue'],
                    'tokenStatus' => 'Pending',
                    'allocatedItem' => $validated['allocationName'] . ' - ' . $validated['academicSession'],
                    'creationDate' => now(),
                    'expiryDate' => Carbon::parse($validated['expiryDate'])->endOfDay(),
                ]);
            }
        });

        return redirect()->route('module3.token.index')
            ->with('success', "Token allocation created successfully for {$numberOfStudents} student(s).");
    }

    public function updateGeneratedToken(Request $request, Token $token)
    {
        if ($token->approvalStatus !== 'pending') {
            return back()->with('error', 'Only tokens awaiting Admin verification can be edited.');
        }

        $validator = Validator::make($request->all(), [
            'tokenValue' => ['required', 'numeric', 'min:0.01'],
            'allocatedItem' => ['required', 'string', 'max:255'],
            'expiryDate' => ['required', 'date', 'after_or_equal:today'],
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput()
                ->with('editTokenId', $token->tokenId);
        }

        $validated = $validator->validated();
        $redeemedValue = max(0, (float) $token->tokenValue - (float) $token->tokenBalance);
        $newTokenValue = (float) $validated['tokenValue'];

        if ($newTokenValue < $redeemedValue) {
            return back()
                ->withErrors(['tokenValue' => 'Token value cannot be less than the amount already redeemed.'])
                ->withInput()
                ->with('editTokenId', $token->tokenId);
        }

        $newBalance = $newTokenValue - $redeemedValue;

        $token->update([
            'tokenValue' => $newTokenValue,
            'tokenBalance' => $newBalance,
            'allocatedItem' => $validated['allocatedItem'],
            'expiryDate' => Carbon::parse($validated['expiryDate'])->endOfDay(),
            'tokenStatus' => 'Pending',
        ]);

        return redirect()->route('module3.token.index')
            ->with('success', 'Token details updated successfully.');
    }

    public function tokenMonitoringView()
    {
        $tokens = Token::with([
            'user',
            'user.eligibilities' => fn ($query) => $query->orderByDesc('eligibilityId'),
        ])
            ->orderByDesc('creationDate')
            ->get();
        $tokenSettings = TokenGenerationSetting::first();

        return view('TokenGenerateManagement.TokenSetting', compact('tokens', 'tokenSettings'));
    }

    public function verifyAndNotifyTokens(Request $request)
    {
        $validated = $request->validate([
            'tokenIds' => ['required', 'array', 'min:1'],
            'tokenIds.*' => ['required', 'integer', 'distinct', 'exists:tokens,tokenId'],
        ]);

        $selectedIds = collect($validated['tokenIds'])->unique()->values();
        $tokens = Token::with('user')
            ->whereIn('tokenId', $selectedIds)
            ->where(function ($query) {
                $query->where('approvalStatus', 'pending')
                    ->orWhere(function ($retryQuery) {
                        $retryQuery->where('approvalStatus', 'approved')
                            ->whereIn('notificationStatus', ['not_sent', 'failed']);
                    });
            })
            ->get();

        if ($tokens->isEmpty()) {
            return redirect()->route('module3.token.monitoring')
                ->with('error', 'Select token records that are pending verification or need notification retry.');
        }

        $sent = 0;
        $failed = 0;
        $skipped = $selectedIds->count() - $tokens->count();

        foreach ($tokens as $token) {
            if ($token->approvalStatus !== 'approved') {
                $token->update([
                    'approvalStatus' => 'approved',
                    'verifiedBy' => Auth::id(),
                    'verificationDate' => now(),
                ]);
            }

            if (! $token->user || blank($token->user->userEmail)) {
                $token->update([
                    'tokenStatus' => 'Pending',
                    'notificationStatus' => 'failed',
                ]);
                Log::warning('Token notification could not be sent because the student has no email address.', [
                    'tokenId' => $token->tokenId,
                    'userId' => $token->userId,
                ]);
                $failed++;
                continue;
            }

            try {
                Mail::to($token->user->userEmail)->send(new TokenIssuedMail($token));
            } catch (TransportExceptionInterface $exception) {
                $token->update([
                    'tokenStatus' => 'Pending',
                    'notificationStatus' => 'failed',
                ]);
                Log::error('Token notification delivery failed.', [
                    'tokenId' => $token->tokenId,
                    'userId' => $token->userId,
                    'exception' => $exception,
                ]);
                $failed++;
                continue;
            }

            $tokenStatus = Carbon::parse($token->expiryDate)->isPast()
                ? 'Expired'
                : ((float) $token->tokenBalance <= 0 ? 'Used' : 'Active');

            $token->update([
                'tokenStatus' => $tokenStatus,
                'notificationStatus' => 'sent',
                'notificationDate' => now(),
            ]);

            Report::create([
                'transactionId' => null,
                'userId' => $token->userId,
                'reportInfo' => 'Your TrustAid token #' . $token->tokenId
                    . ' is ready. Value: RM ' . number_format((float) $token->tokenValue, 2)
                    . ', expires ' . Carbon::parse($token->expiryDate)->format('d M Y') . '.',
            ]);

            $sent++;
        }

        $message = "Verification and notification complete: {$sent} sent, {$failed} failed, {$skipped} skipped.";

        return redirect()->route('module3.token.monitoring')
            ->with($failed > 0 || $skipped > 0 ? 'error' : 'success', $message);
    }

    public function updateTokenSettings(Request $request)
    {
        $validated = $request->validate([
            'defaultTokenValue' => ['required', 'numeric', 'min:0.01'],
            'academicSession' => ['required', 'string', 'max:50'],
            'defaultExpiryDate' => ['required', 'date', 'after_or_equal:today'],
        ]);

        TokenGenerationSetting::updateOrCreate(
            ['settingId' => 1],
            $validated
        );

        return redirect()->route('module3.token.monitoring')
            ->with('success', 'TD HEPA token-generation defaults have been saved.');
    }

    public function advisorTokenList(Request $request)
    {
        $semesters = Eligibility::whereIn('eligibilityStatus', ['approved', 'Approved'])
            ->whereNotNull('semester')
            ->distinct()
            ->orderBy('semester')
            ->pluck('semester');
        $selectedSemester = $request->input('semester');

        $query = Token::with([
            'user',
            'user.eligibilities' => fn ($query) => $query->orderByDesc('eligibilityId'),
        ])
            ->where('approvalStatus', 'approved')
            ->where('notificationStatus', 'sent');

        if ($selectedSemester) {
            $query->where(function ($semesterQuery) use ($selectedSemester) {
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

        $tokens = $query->orderByDesc('creationDate')->get();

        return view('TokenGenerateManagement.AdvisorTokenList', compact(
            'tokens',
            'semesters',
            'selectedSemester'
        ));
    }

}
