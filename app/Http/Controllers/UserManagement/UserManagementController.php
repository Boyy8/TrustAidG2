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

class UserManagementController extends Controller
{
    public function index()
    {
        $users = DB::table('users')
            ->join('roles', 'roles.roleId', '=', 'users.roleId')
            ->select('users.userId', 'users.userName', 'users.userEmail', 'users.isActive', 'roles.roleName')
            ->orderBy('roles.roleId')->orderBy('users.userName')
            ->get();

        $roles = DB::table('roles')->orderBy('roleId')->get();

        return view('UserManagement.ManageUsers', compact('users', 'roles'));
    }

    // Create an account (e.g. PETAKOM staff / advisor) and email the activation link
    public function store(Request $request)
    {
        $data = $request->validate([
            'userName'        => ['required', 'string', 'max:255'],
            'userEmail'       => ['required', 'email', 'unique:users,userEmail'],
            'userPhoneNumber' => ['nullable', 'string', 'max:20'],
            'roleId'          => ['required', 'exists:roles,roleId'],
        ]);

        $user = User::create([
            'roleId'          => $data['roleId'],
            'userName'        => $data['userName'],
            'userEmail'       => $data['userEmail'],
            'userPhoneNumber' => $data['userPhoneNumber'] ?? '',
            'userPassword'    => Str::random(40),
            'isActive'        => false,
            'activationToken' => Str::random(64),
        ]);

        try {
            Mail::to($user->userEmail)->send(new ActivationMail($user));
            return back()->with('status', "Account created. Activation email sent to {$user->userEmail}.");
        } catch (\Throwable $e) {
            return back()->with('status', 'Account created, but the email could not be sent. Use "Resend" later.');
        }
    }

    public function toggle(int $id)
    {
        if ($id === Auth::id()) {
            return back()->withErrors(['user' => 'You cannot deactivate your own account.']);
        }

        $user = User::findOrFail($id);
        $user->isActive = ! $user->isActive;
        $user->save();

        return back()->with('status', $user->userName . ($user->isActive ? ' activated.' : ' deactivated.'));
    }

    public function resend(int $id)
    {
        $user = User::findOrFail($id);
        $user->activationToken = Str::random(64);
        $user->save();

        try {
            Mail::to($user->userEmail)->send(new ActivationMail($user));
            return back()->with('status', "Activation link sent to {$user->userEmail}.");
        } catch (\Throwable $e) {
            return back()->withErrors(['user' => 'The email could not be sent. Check your mail settings in .env.']);
        }
    }
}