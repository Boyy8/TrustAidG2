<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $fin  = DB::table('financials')->where('userId', $user->userId)->first();
        $elig = DB::table('eligibilities')->where('userId', $user->userId)->first();

        return view('UserManagement.UpdateRegistration', compact('user', 'fin', 'elig'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'familyIncome' => ['required', 'numeric', 'min:0'],
            'financialAid' => ['required', 'string', 'max:255'],
        ]);

        $id = Auth::id();

        if (DB::table('financials')->where('userId', $id)->exists()) {
            DB::table('financials')->where('userId', $id)->update($data + ['updated_at' => now()]);
        } else {
            DB::table('financials')->insert($data + ['userId' => $id, 'created_at' => now(), 'updated_at' => now()]);
        }

        return back()->with('status', 'Registration details updated.');
    }
}