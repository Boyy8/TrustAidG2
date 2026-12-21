<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();
    $user->load('role');

    return view('UserManagement.UpdateProfile', compact('user'));
}
    public function update(Request $request)
    {
        $data = $request->validate([
            'userName'        => ['required', 'string', 'max:255'],
            'userPhoneNumber' => ['required', 'string', 'max:20'],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update($data);

        return back()->with('status', 'Profile updated successfully.');
    }

    public function password(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->userPassword)) {
            return back()->withErrors(['current_password' => 'Your current password is incorrect.']);
        }

        $user->userPassword = $request->password;   // hashed by the model cast
        $user->save();

        return back()->with('status', 'Password changed successfully.');
    }
}