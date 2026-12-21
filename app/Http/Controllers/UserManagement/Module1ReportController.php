<?php

namespace App\Http\Controllers\UserManagement;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class Module1ReportController extends Controller
{
    private function shortlistQuery()
    {
        return DB::table('eligibilities')
            ->join('users', 'users.userId', '=', 'eligibilities.userId')
            ->leftJoin('financials', 'financials.financialId', '=', 'eligibilities.financialId')
            ->whereIn('eligibilities.eligibilityStatus', ['Eligible', 'Approved'])
            ->select(
                'users.userName', 'users.userEmail', 'users.matricNo',
                'financials.familyIncome', 'financials.financialAid',
                'eligibilities.eligibilityStatus', 'eligibilities.verificationDate'
            )
            ->orderBy('users.userName');
    }

    public function index()
    {
        $isAdmin = Auth::user()->role->roleName === 'Admin';

        $studentIds = DB::table('users')
            ->join('roles', 'roles.roleId', '=', 'users.roleId')
            ->where('roles.roleName', 'Student');

        $totalStudents = (clone $studentIds)->count();
        $activated     = (clone $studentIds)->where('users.isActive', true)->count();

        $summary = DB::table('eligibilities')
            ->select('eligibilityStatus', DB::raw('COUNT(*) as total'))
            ->groupBy('eligibilityStatus')->pluck('total', 'eligibilityStatus');

        $shortlist = $this->shortlistQuery()->get();

        $criteria = DB::table('eligibility_criteria')
            ->leftJoin('users', 'users.userId', '=', 'eligibility_criteria.setBy')
            ->select('eligibility_criteria.maxIncome', 'eligibility_criteria.created_at', 'users.userName')
            ->orderByDesc('criteriaId')->limit(10)->get();

        $notifications = DB::table('eligibilities')
            ->join('users', 'users.userId', '=', 'eligibilities.userId')
            ->select('users.userName', 'users.userEmail', 'eligibilities.eligibilityStatus',
                     'eligibilities.notificationStatus', 'eligibilities.notificationDate')
            ->orderByDesc('eligibilities.notificationDate')->limit(50)->get();

        $access = $isAdmin
            ? DB::table('login_logs')->orderByDesc('logId')->limit(30)->get()
            : collect();

        return view('UserManagement.Module1Reports', compact(
            'isAdmin', 'totalStudents', 'activated', 'summary',
            'shortlist', 'criteria', 'notifications', 'access'
        ));
    }

    public function exportShortlist()
    {
        $rows = $this->shortlistQuery()->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Matric No', 'Family Income (RM)', 'Financial Aid', 'Status', 'Verified On']);
            foreach ($rows as $r) {
                fputcsv($out, [$r->userName, $r->userEmail, $r->matricNo, $r->familyIncome,
                               $r->financialAid, $r->eligibilityStatus, $r->verificationDate]);
            }
            fclose($out);
        }, 'eligible_students_' . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}