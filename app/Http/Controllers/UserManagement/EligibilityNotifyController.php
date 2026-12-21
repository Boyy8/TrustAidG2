<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use App\Mail\ActivationMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class EligibilityNotifyController extends Controller
{
    private function studentsQuery()
    {
        return DB::table('users')
            ->join('roles', 'roles.roleId', '=', 'users.roleId')
            ->join('financials', 'financials.userId', '=', 'users.userId')
            ->leftJoin('eligibilities', 'eligibilities.userId', '=', 'users.userId')
            ->where('roles.roleName', 'Student')
            ->select(
                'users.userId', 'users.userName', 'users.userEmail', 'users.isActive',
                'financials.financialId', 'financials.familyIncome',
                'eligibilities.eligibilityStatus', 'eligibilities.notificationStatus'
            );
    }

    public function index()
    {
        $students = $this->studentsQuery()->orderBy('users.userName')->get();
        return view('UserManagement.NotifyEligible', compact('students'));
    }

    public function send(Request $request)
    {
        $request->validate(['max_income' => ['required', 'numeric', 'min:0']]);
        $max = (float) $request->max_income;

        // Keep a record of the criteria used (shown in the Criteria Report)
        DB::table('eligibility_criteria')->insert([
            'maxIncome'  => $max,
            'setBy'      => Auth::id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Only students who have NOT activated yet (already-active ones are left alone)
        $students = $this->studentsQuery()->where('users.isActive', false)->get();

        $sent = 0; $notEligible = 0; $failed = 0;

        foreach ($students as $s) {
            $eligible = (float) $s->familyIncome <= $max;
            $notification = 'Not Required';

            if ($eligible) {
                try {
                    $user = User::find($s->userId);
                    $user->activationToken = Str::random(64);
                    $user->save();
                    Mail::to($user->userEmail)->send(new ActivationMail($user));
                    $notification = 'Sent';
                    $sent++;
                } catch (\Throwable $e) {
                    $notification = 'Failed';
                    $failed++;
                }
            } else {
                $notEligible++;
            }

            DB::table('eligibilities')->updateOrInsert(
                ['userId' => $s->userId],
                [
                    'financialId'        => $s->financialId,
                    'eligibilityStatus'  => $eligible ? 'Eligible' : 'Not Eligible',
                    'verifiedBy'         => Auth::id(),
                    'verificationDate'   => now()->toDateString(),
                    'justification'      => "Family income RM{$s->familyIncome} vs criteria max RM{$max}",
                    'notificationStatus' => $notification,
                    'notificationDate'   => now()->toDateString(),
                    'created_at'         => now(),
                    'updated_at'         => now(),
                ]
            );
        }

        return back()->with('status',
            "Done: $sent activation email(s) sent, $notEligible not eligible" . ($failed ? ", $failed failed to send." : '.'));
    }
}