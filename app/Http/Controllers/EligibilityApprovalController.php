<?php

namespace App\Http\Controllers;

use App\Models\SelectionCriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EligibilityApprovalController extends Controller
{
    public function criteriaIndex()
    {
        $activeCriteria = SelectionCriteria::where('isActive', true)
            ->orderByDesc('criteriaId')
            ->first();

        $criteriaList = SelectionCriteria::with('creator')
            ->orderByDesc('criteriaId')
            ->get();

        return view('EligibilityApproval.CriteriaSettingView', compact('activeCriteria', 'criteriaList'));
    }

    public function criteriaStore(Request $request)
    {
        $validated = $request->validate([
            'semester' => ['required', 'string', 'max:50'],
            'maxFamilyIncome' => ['nullable', 'numeric', 'min:0'],
            'minCgpa' => ['nullable', 'numeric', 'min:0', 'max:4'],
            'zakatRule' => ['required', 'in:any,required,excluded'],
            'scholarshipRule' => ['required', 'in:any,required,excluded'],
            'ptptnRule' => ['required', 'in:any,required,excluded'],
            'isActive' => ['nullable', 'boolean'],
        ]);

        $isActive = $request->boolean('isActive', true);

        if ($isActive) {
            SelectionCriteria::where('isActive', true)->update(['isActive' => false]);
        }

        SelectionCriteria::create([
            'semester' => $validated['semester'],
            'maxFamilyIncome' => $validated['maxFamilyIncome'] ?? null,
            'minCgpa' => $validated['minCgpa'] ?? null,
            'zakatRule' => $validated['zakatRule'],
            'scholarshipRule' => $validated['scholarshipRule'],
            'ptptnRule' => $validated['ptptnRule'],
            'createdBy' => Auth::id(),
            'isActive' => $isActive,
        ]);

        return redirect()
            ->route('module2.criteria.index')
            ->with('success', 'Selection criteria saved successfully.');
    }

    public function criteriaActivate(int $criteriaId)
    {
        $criteria = SelectionCriteria::findOrFail($criteriaId);

        SelectionCriteria::where('isActive', true)->update(['isActive' => false]);
        $criteria->update(['isActive' => true]);

        return redirect()
            ->route('module2.criteria.index')
            ->with('success', "Criteria for {$criteria->semester} is now active.");
    }
}
