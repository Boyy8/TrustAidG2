<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function changePasswordForm()
    {
        /** @var User $student */
        $student = Auth::user();

        return view('EligibilityApproval.ChangePasswordView', compact('student'));
    }

    public function updatePassword(Request $request)
    {
        /** @var User $student */
        $student = Auth::user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $student->update([
            'userPassword' => $validated['password'],
            'mustChangePassword' => false,
        ]);

        return redirect()
            ->route('module2.student.profile')
            ->with('success', 'Password updated successfully. Please complete your profile details.');
    }

    public function profileForm()
    {
        /** @var User $student */
        $student = Auth::user();

        if ($student->mustChangePassword) {
            return redirect()
                ->route('module2.student.password')
                ->with('error', 'You must change your temporary password before updating your profile.');
        }

        $maskedBankAccount = $student->maskedBankAccountNumber();

        return view('EligibilityApproval.ProfileUpdateView', compact('student', 'maskedBankAccount'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $student */
        $student = Auth::user();

        if ($student->mustChangePassword) {
            return redirect()
                ->route('module2.student.password')
                ->with('error', 'You must change your temporary password before updating your profile.');
        }

        $bankRequired = empty($student->bankAccountNumber) ? 'required' : 'nullable';

        $validated = $request->validate([
            'fullName' => ['required', 'string', 'max:255'],
            'userPhoneNumber' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:500'],
            'bankName' => ['required', 'string', 'max:100'],
            'bankAccountNumber' => [$bankRequired, 'string', 'max:50'],
        ]);

        $updates = [
            'fullName' => $validated['fullName'],
            'userPhoneNumber' => $validated['userPhoneNumber'],
            'address' => $validated['address'],
            'bankName' => $validated['bankName'],
        ];

        if (! empty($validated['bankAccountNumber'])) {
            $updates['bankAccountNumber'] = $validated['bankAccountNumber'];
        }

        $student->fill($updates);

        if (
            ! empty($student->userPhoneNumber)
            && ! empty($student->address)
            && ! empty($student->bankName)
            && ! empty($student->bankAccountNumber)
        ) {
            $student->profileCompletedAt = $student->profileCompletedAt ?? now();
        }

        $student->save();

        return redirect()
            ->route('module2.student.profile')
            ->with('success', 'Profile details updated successfully.');
    }
}
